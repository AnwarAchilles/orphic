<?php

namespace Orphic;

/**
 * Media
 *
 * Images, videos and audio used by compositions, served through GET /api/media?src=:
 *  - a remote URL is downloaded once into dist/assets/media/remote/ (same origin afterwards: the canvas is
 *    never "tainted", exports keep working, FFmpeg reads the local copy);
 *  - every file is answered with byte ranges (206), so the browser can seek videos frame by frame
 *    (PHP's built-in server does not do ranges for static files).
 */
class Media
{
  public const TYPES = [
    'mp4' => 'video/mp4', 'm4v' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime', 'ogv' => 'video/ogg',
    'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif',
    'avif' => 'image/avif', 'svg' => 'image/svg+xml',
    'mp3' => 'audio/mpeg', 'ogg' => 'audio/ogg', 'oga' => 'audio/ogg', 'opus' => 'audio/ogg', 'wav' => 'audio/wav',
    'm4a' => 'audio/mp4', 'aac' => 'audio/aac', 'flac' => 'audio/flac',
  ];

  public static function dir(): string
  {
    $dir = Orphic::path('dist/assets/media/remote');
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    return $dir;
  }

  /** The local file of a src: a path relative to dist/, or a URL (downloaded once). Null when unknown. */
  public static function local(string $src): ?string
  {
    $src = trim($src);
    if ($src === '') {
      return null;
    }
    if (preg_match('#^https?://#i', $src)) {
      $existing = glob(self::dir() . '/' . self::key($src) . '.*') ?: [];
      foreach ($existing as $file) {
        if (!str_ends_with($file, '.part')) {
          return $file;
        }
      }
      return self::download($src);
    }
    $root = realpath(Orphic::path('dist'));
    $file = realpath($root . '/' . ltrim(parse_url($src, PHP_URL_PATH) ?: $src, '/'));
    return ($file && $root && str_starts_with($file, $root) && is_file($file)) ? $file : null;
  }

  public const VIDEO = ['mp4', 'm4v', 'mov', 'webm', 'mkv', 'ogv', 'avi'];

  /**
   * An edit proxy of a video for the canvas: H.264, no taller than $height, a keyframe every 12 frames
   * (seeking a frame decodes ≤ 12 frames instead of a whole long GOP), no audio, faststart.
   * Made once with FFmpeg and kept in dist/assets/media/proxy/; without FFmpeg the original is used.
   */
  public static function proxy(string $file, int $height): string
  {
    $height = max(144, min($height ?: 1080, 2160));
    $ffmpeg = Orphic::ffmpeg();
    if (!$ffmpeg || !in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::VIDEO, true)) {
      return $file;
    }
    $dir = Orphic::path('dist/assets/media/proxy');
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    $out = $dir . '/' . substr(sha1($file . '|' . filesize($file) . '|' . filemtime($file)), 0, 20) . "-{$height}p.mp4";
    if (is_file($out)) {
      return $out;
    }
    $part = substr($out, 0, -4) . '.part.mp4';
    @set_time_limit(0);
    [$code] = Render::run([$ffmpeg, '-y', '-hide_banner', '-loglevel', 'error', '-i', $file,
      '-vf', "scale=-2:'min($height,ih)'", '-c:v', 'libx264', '-preset', 'veryfast', '-crf', '20',
      '-g', '12', '-keyint_min', '12', '-sc_threshold', '0', '-pix_fmt', 'yuv420p', '-movflags', '+faststart', '-an', $part]);
    if ($code !== 0 || !is_file($part) || filesize($part) < 1024) {
      @unlink($part);
      return $file;
    }
    rename($part, $out);
    return $out;
  }

  /** Send a file with byte-range support, then stop. */
  public static function stream(string $file): never
  {
    $size = filesize($file);
    $type = self::TYPES[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    $start = 0;
    $end = $size - 1;
    header('Content-Type: ' . $type);
    header('Accept-Ranges: bytes');
    header('Cache-Control: public, max-age=604800');
    header('Access-Control-Allow-Origin: *');
    if (preg_match('/bytes=(\d*)-(\d*)/', (string) ($_SERVER['HTTP_RANGE'] ?? ''), $m) && ($m[1] !== '' || $m[2] !== '')) {
      if ($m[1] === '') {
        $start = max(0, $size - (int) $m[2]);
      } else {
        $start = min((int) $m[1], $size - 1);
        if ($m[2] !== '') {
          $end = min((int) $m[2], $size - 1);
        }
      }
      http_response_code(206);
      header("Content-Range: bytes $start-$end/$size");
    }
    header('Content-Length: ' . ($end - $start + 1));
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
      exit;
    }
    $fp = fopen($file, 'rb');
    fseek($fp, $start);
    $left = $end - $start + 1;
    while ($left > 0 && !feof($fp)) {
      $chunk = fread($fp, (int) min(262144, $left));
      if ($chunk === false) {
        break;
      }
      echo $chunk;
      $left -= strlen($chunk);
      flush();
    }
    fclose($fp);
    exit;
  }

  /** The kind of a file by its extension: image, video, audio — or null. */
  public static function kind(string $file): ?string
  {
    $type = self::TYPES[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? '';
    return $type ? strtok($type, '/') : null;
  }

  /**
   * The asset library by folder: uploads (dist/assets/media/: uploads and your own files), remote
   * (copies cached from URLs) and proxy (light video copies made by FFmpeg for the canvas).
   */
  public static function library(): array
  {
    $root = Orphic::path('dist/assets/media');
    $list = [];
    foreach (['' => 'uploads', '/remote' => 'remote', '/proxy' => 'proxy'] as $sub => $folder) {
      $remote = $folder !== 'uploads';
      foreach (glob($root . $sub . '/*') ?: [] as $file) {
        $kind = is_file($file) ? self::kind($file) : null;
        if (!$kind || str_ends_with($file, '.part')) {
          continue;
        }
        $list[] = [
          'file' => basename($file),
          'src' => 'assets/media' . $sub . '/' . basename($file),
          'kind' => $kind,
          'bytes' => filesize($file),
          'time' => filemtime($file),
          'format' => strtolower(pathinfo($file, PATHINFO_EXTENSION)),
          'folder' => $folder,
          'remote' => $remote,
        ];
      }
    }
    $order = ['uploads' => 0, 'remote' => 1, 'proxy' => 2];
    usort($list, fn($a, $b) => [$order[$a['folder']], -$a['time']] <=> [$order[$b['folder']], -$b['time']]);
    return $list;
  }

  /** Save an uploaded file (raw bytes) into dist/assets/media/, never overwriting. Returns its entry. */
  public static function upload(string $name, string $bytes): array
  {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!isset(self::TYPES[$ext]) || $ext === 'svg') {
      throw new \InvalidArgumentException('Unsupported file type .' . $ext . ' (images, videos and audio only)');
    }
    if (strlen($bytes) < 16) {
      throw new \InvalidArgumentException('The file arrived empty (too large for the server?)');
    }
    $dir = Orphic::path('dist/assets/media');
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    $base = Composition::slug(pathinfo($name, PATHINFO_FILENAME)) ?: 'file';
    $file = "$base.$ext";
    for ($n = 2; is_file("$dir/$file"); $n++) {
      $file = "$base-$n.$ext";
    }
    file_put_contents("$dir/$file", $bytes);
    return ['file' => $file, 'src' => "assets/media/$file", 'kind' => self::kind($file), 'bytes' => strlen($bytes), 'time' => time(),
      'format' => $ext, 'folder' => 'uploads', 'remote' => false];
  }

  /** Fetch a URL into the library (dist/assets/media/remote/, once) — the same copy a composition src uses. */
  public static function fetch(string $url): array
  {
    $url = trim($url);
    if (!preg_match('#^https?://#i', $url)) {
      throw new \InvalidArgumentException('Paste a link that starts with http:// or https://');
    }
    $file = self::local($url);
    if (!$file || !self::kind($file)) {
      throw new \RuntimeException("$url is not a downloadable image, video or audio file (use a direct link, not a web page)");
    }
    return ['file' => basename($file), 'src' => 'assets/media/remote/' . basename($file), 'url' => $url, 'kind' => self::kind($file),
      'bytes' => filesize($file), 'time' => filemtime($file), 'format' => strtolower(pathinfo($file, PATHINFO_EXTENSION)),
      'folder' => 'remote', 'remote' => true];
  }

  /** Delete a library file (src relative to dist/, inside assets/media/). */
  public static function remove(string $src): bool
  {
    $root = realpath(Orphic::path('dist/assets/media'));
    $file = realpath(Orphic::path('dist/' . ltrim(str_replace('\\', '/', $src), '/')));
    // Windows: drive-letter case can differ, a read-only flag blocks unlink, and a warning would break the JSON
    if (!$root || !$file || !str_starts_with(strtolower($file), strtolower($root . DIRECTORY_SEPARATOR)) || !is_file($file)) {
      return false;
    }
    @chmod($file, 0666);
    clearstatcache(true, $file);
    return @unlink($file) || !is_file($file);
  }

  private static function key(string $url): string
  {
    return substr(sha1($url), 0, 20);
  }

  private static function download(string $url): ?string
  {
    $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
    $path = self::dir() . '/' . self::key($url);
    $part = "$path.part";
    if (!function_exists('curl_init')) {
      $data = @file_get_contents($url, false, stream_context_create(['http' => ['header' => 'User-Agent: Orphic/' . Orphic::VERSION . "\r\n", 'timeout' => 120]]));
      if ($data === false) {
        return null;
      }
      file_put_contents($part, $data);
      $type = '';
    } else {
      $out = fopen($part, 'wb');
      $curl = curl_init($url);
      curl_setopt_array($curl, [
        CURLOPT_FILE => $out, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 6,
        CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => 600, CURLOPT_USERAGENT => 'Orphic/' . Orphic::VERSION,
      ]);
      $ok = curl_exec($curl);
      $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
      $type = strtolower((string) curl_getinfo($curl, CURLINFO_CONTENT_TYPE));
      curl_close($curl);
      fclose($out);
      if (!$ok || $code >= 400 || filesize($part) < 16) {
        @unlink($part);
        return null;
      }
    }
    if (!isset(self::TYPES[$ext])) {
      $ext = array_search(strtok($type, ';'), self::TYPES, true) ?: 'bin';
    }
    rename($part, "$path.$ext");
    return "$path.$ext";
  }
}
