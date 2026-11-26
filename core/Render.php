<?php

namespace Orphic;

/**
 * Render
 *
 * The media-processing side of the pipeline. The browser engine draws every frame
 * deterministically (frame N is always the same picture) and hands it over; Render
 * keeps the frames of a job and lets FFmpeg encode them — with the audio tracks mixed in.
 *
 *   start(composition)        → job id, storage/renders/<job>/
 *   frame(job, index, image)  → storage/renders/<job>/frames/frame_000001.png
 *   finish(job, format)       → storage/renders/<job>/<id>.<ext>
 */
class Render
{
  public const FORMATS = ['mp4', 'webm', 'mov', 'gif', 'png'];

  public static function root(): string
  {
    return Orphic::path('storage/renders');
  }

  public static function start(array $composition, string $format = 'mp4'): array
  {
    $c = Composition::normalize($composition);
    $errors = Composition::validate($c);
    if ($errors) {
      throw new \InvalidArgumentException('Invalid composition: ' . implode('; ', $errors));
    }
    $format = self::format($format);

    $job = date('Ymd-His') . '-' . $c['id'] . '-' . substr(bin2hex(random_bytes(3)), 0, 6);
    $dir = self::dir($job);
    mkdir($dir . '/frames', 0775, true);

    $meta = [
      'job'         => $job,
      'id'          => $c['id'],
      'format'      => $format,
      'width'       => $c['width'],
      'height'      => $c['height'],
      'fps'         => $c['fps'],
      'duration'    => $c['duration'],
      'totalFrames' => Composition::frames($c),
      'status'      => 'rendering',
      'created'     => date('c'),
    ];
    file_put_contents($dir . '/composition.json', json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    self::meta($job, $meta);
    return $meta;
  }

  /** Save one frame. $image is a data URL (png, jpeg or webp) or raw base64 png. */
  public static function frame(string $job, int $index, string $image): array
  {
    $meta = self::meta($job);
    if ($index < 0 || $index >= $meta['totalFrames']) {
      throw new \OutOfRangeException("Frame $index is outside 0..". ($meta['totalFrames'] - 1));
    }
    if (preg_match('#^data:image/(png|jpeg|webp);base64,#', $image, $m)) {
      $image = substr($image, strlen($m[0]));
    }
    $binary = base64_decode($image, true);
    if ($binary === false || strlen($binary) < 8) {
      throw new \InvalidArgumentException('Frame image is not valid base64 data');
    }
    return self::frameBytes($job, $index, $binary);
  }

  /** Save one frame from its raw bytes (png, jpeg or webp). Written to a temp file first, then renamed. */
  public static function frameBytes(string $job, int $index, string $binary): array
  {
    $meta = self::meta($job);
    if ($index < 0 || $index >= $meta['totalFrames']) {
      throw new \OutOfRangeException("Frame $index is outside 0.." . ($meta['totalFrames'] - 1));
    }
    if (strlen($binary) < 8) {
      throw new \InvalidArgumentException("Frame $index arrived empty (request too large for the server?)");
    }
    $file = sprintf('%s/frames/frame_%06d.%s', self::dir($job), $index, self::sniff($binary));
    if (file_put_contents("$file.part", $binary) !== strlen($binary) || !rename("$file.part", $file)) {
      throw new \RuntimeException("Frame $index could not be written (disk full?)");
    }
    return ['job' => $job, 'index' => $index, 'saved' => true];
  }

  /** Encode the frames with FFmpeg. */
  public static function finish(string $job, ?string $format = null): array
  {
    $meta = self::meta($job);
    $format = self::format($format ?? $meta['format']);
    $dir = self::dir($job);
    $frames = array_values(array_filter(glob($dir . '/frames/frame_*.*') ?: [], fn($f) => !str_ends_with($f, '.part')));
    sort($frames);

    if (count($frames) < $meta['totalFrames']) {
      $have = array_flip(array_map(fn($f) => (int) substr(basename($f), 6, 6), $frames));
      $missing = array_values(array_filter(range(0, $meta['totalFrames'] - 1), fn($i) => !isset($have[$i])));
      throw new \RuntimeException(sprintf('Only %d of %d frames were received (missing: %s) — export again',
        count($frames), $meta['totalFrames'], implode(', ', array_slice($missing, 0, 10)) . (count($missing) > 10 ? ', …' : '')));
    }
    $ext = pathinfo($frames[0], PATHINFO_EXTENSION);

    if ($format === 'png') {
      $output = self::zip($job, $meta, $frames);
    } else {
      $ffmpeg = Orphic::ffmpeg();
      if (!$ffmpeg) {
        throw new \RuntimeException('FFmpeg was not found. Run: php cast ffmpeg --install (or set ORPHIC_FFMPEG to its path).');
      }
      $output = $dir . '/' . $meta['id'] . '.' . $format;
      $c = json_decode((string) file_get_contents($dir . '/composition.json'), true);
      $command = self::command($ffmpeg, $dir . "/frames/frame_%06d.$ext", $output, $format, $c);
      [$code, $log] = self::run($command);
      file_put_contents($dir . '/ffmpeg.log', implode(' ', $command) . "\n\n" . implode("\n", $log));
      if ($code !== 0 || !is_file($output)) {
        $meta['status'] = 'failed';
        self::meta($job, $meta);
        throw new \RuntimeException('FFmpeg failed (exit ' . $code . '): ' . implode("\n", array_slice($log, -6)));
      }
    }

    if (getenv('ORPHIC_KEEP_FRAMES') !== '1') {
      array_map('unlink', $frames);
    }
    $meta['status'] = 'done';
    $meta['format'] = $format;
    $meta['output'] = basename($output);
    $meta['bytes']  = filesize($output);
    $meta['path']   = $output;
    $meta['finished'] = date('c');
    self::meta($job, $meta);
    return $meta;
  }

  /** Build the FFmpeg command line for a format, mixing the audio tracks when there are any. */
  public static function command(string $ffmpeg, string $pattern, string $output, string $format, array $c): array
  {
    $fps = (int) $c['fps'];
    $duration = (float) $c['duration'];
    // a list of arguments, run without a shell: no quoting, so "%06d" survives on Windows too
    $args = [$ffmpeg, '-y', '-hide_banner', '-loglevel', 'error',
      '-framerate', (string) $fps, '-i', $pattern];

    // audio: every local track becomes an input, delayed/faded/leveled, then mixed
    $filters = [];
    $labels = [];
    $input = 1;
    if ($format !== 'gif') {
      foreach (array_merge($c['audio'] ?? [], Composition::videoTracks($c), Composition::narrationTracks($c), Composition::soundTracks($c)) as $track) {
        $src = self::asset((string) ($track['src'] ?? ''));
        if (!$src) {
          continue;
        }
        if (!empty($track['loop'])) {
          array_push($args, '-stream_loop', '-1');
        }
        $args[] = '-i';
        $args[] = $src;
        $chain = [];
        if (!empty($track['trim']) || isset($track['end'])) {
          $trim = ['start=' . (float) ($track['trim'] ?? 0)];
          if (isset($track['end'])) { // a video's sound stops with its element
            $trim[] = 'duration=' . max(0.01, (float) $track['end'] - (float) ($track['start'] ?? 0));
          }
          $chain[] = 'atrim=' . implode(':', $trim);
          $chain[] = 'asetpts=PTS-STARTPTS';
        }
        $ms = (int) round(((float) ($track['start'] ?? 0)) * 1000);
        if ($ms > 0) {
          $chain[] = "adelay=$ms:all=1";
        }
        $chain[] = 'volume=' . (float) ($track['volume'] ?? 1);
        if (isset($track['duck']) && (float) $track['duck'] < 1 && ($duck = self::duckExpression(Composition::narrationSpans($c), (float) $track['duck']))) {
          $chain[] = "volume='$duck':eval=frame";
        }
        if (!empty($track['fadeIn'])) {
          $chain[] = 'afade=t=in:st=' . (float) ($track['start'] ?? 0) . ':d=' . (float) $track['fadeIn'];
        }
        if (!empty($track['fadeOut'])) {
          // a track with an end (a sound cut after its duration) fades before that end, music before the video ends
          $end = isset($track['end']) ? min((float) $track['end'], $duration) : $duration;
          $chain[] = 'afade=t=out:st=' . max(0, $end - (float) $track['fadeOut']) . ':d=' . (float) $track['fadeOut'];
        }
        $filters[] = "[$input:a]" . implode(',', $chain) . "[a$input]";
        $labels[] = "[a$input]";
        $input++;
      }
    }

    if ($format === 'gif') {
      $gifFps = min($fps, 25);
      $args[] = '-filter_complex';
      $args[] = "[0:v]fps=$gifFps,split[a][b];[a]palettegen=stats_mode=diff[p];[b][p]paletteuse=dither=sierra2_4a";
      array_push($args, '-loop', '0');
    } else {
      if ($labels) {
        $filters[] = implode('', $labels) . 'amix=inputs=' . count($labels) . ':normalize=0:duration=longest[aout]';
        $args[] = '-filter_complex';
        $args[] = implode(';', $filters);
        array_push($args, '-map', '0:v', '-map', '[aout]');
      }
      array_push($args, ...explode(' ', match ($format) {
        'mp4'  => '-c:v libx264 -preset medium -crf 18 -pix_fmt yuv420p -movflags +faststart',
        'webm' => '-c:v libvpx-vp9 -b:v 0 -crf 32 -row-mt 1 -pix_fmt yuv420p',
        'mov'  => '-c:v prores_ks -profile:v 3 -pix_fmt yuv422p10le',
      }));
      if ($labels) {
        array_push($args, ...explode(' ', match ($format) {
          'webm'  => '-c:a libopus -b:a 160k',
          'mov'   => '-c:a pcm_s16le',
          default => '-c:a aac -b:a 192k',
        }));
      }
    }
    array_push($args, '-t', (string) $duration, $output);
    return $args;
  }

  /**
   * Music ducking as an FFmpeg expression: 1, or `duck` while a voice (scene narration or timeline voice) speaks (0.3 s ramps).
   * Same curve as Orphic duckAt() in the browser.
   */
  public static function duckExpression(array $spans, float $duck, float $ramp = 0.3): ?string
  {
    if (!$spans) {
      return null;
    }
    $f = fn($v) => rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
    $parts = array_map(fn($s) => sprintf('clip((t-%s)/%s,0,1)*clip((%s-t)/%s,0,1)',
      $f($s['from'] - $ramp), $f($ramp), $f($s['to'] + $ramp), $f($ramp)), $spans);
    $max = array_shift($parts);
    foreach ($parts as $p) {
      $max = "max($max,$p)";
    }
    return sprintf('1-%s*%s', $f(1 - $duck), $max);
  }

  /** Run a command given as a list of arguments, without a shell. Returns [exit code, output lines]. */
  public static function run(array $command): array
  {
    $process = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    if (!is_resource($process)) {
      return [127, ['could not start ' . $command[0]]];
    }
    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($process);
    return [$code, array_values(array_filter(explode("\n", str_replace("\r", '', $output)), 'strlen'))];
  }

  public static function meta(string $job, ?array $meta = null): array
  {
    $file = self::dir($job) . '/job.json';
    if ($meta !== null) {
      file_put_contents($file, json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
      return $meta;
    }
    if (!is_file($file)) {
      throw new \RuntimeException("Render job \"$job\" does not exist");
    }
    return json_decode((string) file_get_contents($file), true);
  }

  public static function output(string $job): ?string
  {
    $meta = self::meta($job);
    $file = isset($meta['output']) ? self::dir($job) . '/' . $meta['output'] : null;
    return $file && is_file($file) ? $file : null;
  }

  /** Delete a render job folder (frames, output, metadata). */
  public static function remove(string $job): bool
  {
    $dir = self::dir($job);
    if (!is_dir($dir)) {
      return false;
    }
    $items = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($items as $item) {
      $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    return rmdir($dir);
  }

  public static function jobs(int $limit = 20): array
  {
    $list = [];
    foreach (array_reverse(glob(self::root() . '/*/job.json') ?: []) as $file) {
      $meta = json_decode((string) file_get_contents($file), true);
      unset($meta['path']);
      $list[] = $meta;
      if (count($list) >= $limit) {
        break;
      }
    }
    return $list;
  }

  public static function dir(string $job): string
  {
    if (!preg_match('/^[a-z0-9-]{8,120}$/', $job)) {
      throw new \InvalidArgumentException('Invalid render job id');
    }
    return self::root() . '/' . $job;
  }

  public static function format(string $format): string
  {
    $format = strtolower($format);
    if (!in_array($format, self::FORMATS, true)) {
      throw new \InvalidArgumentException('Format must be one of: ' . implode(', ', self::FORMATS));
    }
    return $format;
  }

  /** Resolve an asset path (relative to dist/) to a real file inside the project, or null. */
  public static function asset(string $src): ?string
  {
    if ($src === '') {
      return null;
    }
    if (preg_match('#^https?://#i', $src)) {
      return Media::local($src); // downloaded once into dist/assets/media/remote/
    }
    $public = realpath(Orphic::path('dist'));
    $file = realpath($public . '/' . ltrim($src, '/'));
    return ($file && $public && str_starts_with($file, $public) && is_file($file)) ? $file : null;
  }

  private static function zip(string $job, array $meta, array $frames): string
  {
    if (!class_exists(\ZipArchive::class)) {
      throw new \RuntimeException('The PHP zip extension is required for image sequences');
    }
    $output = self::dir($job) . '/' . $meta['id'] . '-frames.zip';
    $zip = new \ZipArchive();
    $zip->open($output, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
    foreach ($frames as $frame) {
      $zip->addFile($frame, basename($frame));
    }
    $zip->close();
    return $output;
  }

  private static function sniff(string $binary): string
  {
    return match (true) {
      str_starts_with($binary, "\x89PNG") => 'png',
      str_starts_with($binary, "\xFF\xD8") => 'jpg',
      str_starts_with($binary, 'RIFF') => 'webp',
      default => throw new \InvalidArgumentException('Frame must be a PNG, JPEG or WebP image'),
    };
  }
}
