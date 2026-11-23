<?php

namespace Cineva;

/**
 * Liberation
 *
 * Portable tools kept next to the runite in @liberation/<name>@<version>/, the folder
 * of Rune's Liberation mode, recorded in @liberation/liberation.json the same way.
 * Cineva downloads them itself: the Sentinel downloader of Rune 1.21 uses
 * CURLOPT_XFERINFOFUNCTION, which PHP defines only from 8.2.
 *
 *   ffmpeg       video encoding (php cast ffmpeg --install)
 *   cloudflared  Cloudflare Tunnel (php cast tunnel --install)
 */
class Liberation
{
  public static function root(): string
  {
    return Cineva::path('@liberation');
  }

  /** Find an executable of a kept tool, searching its folders recursively. */
  public static function find(string $name, string $binary): ?string
  {
    $candidates = PHP_OS_FAMILY === 'Windows' ? [$binary . '.exe'] : [$binary];
    foreach (glob(self::root() . "/$name@*", GLOB_ONLYDIR) ?: [] as $dir) {
      $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
      foreach ($files as $file) {
        $base = $file->getFilename();
        // exact name (ffmpeg, ffmpeg.exe) or a release name without extension (cloudflared-linux-amd64)
        $named = str_starts_with($base, $binary . '-') && (!str_contains($base, '.') || str_ends_with($base, '.exe'));
        if ($file->isFile() && (in_array($base, $candidates, true) || $named)) {
          if (PHP_OS_FAMILY !== 'Windows') {
            @chmod($file->getPathname(), 0755);
          }
          return $file->getPathname();
        }
      }
    }
    return null;
  }

  /**
   * Download $url into @liberation/<name>@<version>/, unpack zip / tgz archives,
   * record it in liberation.json. Returns [true, null] or [false, problem].
   */
  public static function fetch(string $name, string $url, string $version = 'latest', ?callable $progress = null, ?string $filename = null): array
  {
    $dir = self::root() . "/$name@$version";
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
      return [false, "can not create $dir"];
    }
    $file = $dir . '/' . ($filename ?? (basename((string) parse_url($url, PHP_URL_PATH)) ?: $name));
    [$ok, $problem] = self::download($url, $file, $progress);
    if (!$ok) {
      return [false, $problem];
    }

    if (preg_match('/\.(zip|tgz|tar\.gz|tar\.xz)$/i', $file)) {
      [$ok, $problem] = self::unpack($file, $dir);
      if (!$ok) {
        return [false, $problem];
      }
    }

    $record = self::root() . '/liberation.json';
    $json = is_file($record) ? (json_decode((string) file_get_contents($record), true) ?: []) : [];
    $json['updated'] = gmdate('Y-m-d\TH:i:s\Z');
    $json[$name] = ['version' => $version, 'os' => strtolower(PHP_OS_FAMILY), 'arch' => php_uname('m'), 'source' => $url];
    file_put_contents($record, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return [true, null];
  }

  public static function download(string $url, string $file, ?callable $progress = null): array
  {
    $part = $file . '.part';
    $handle = fopen($part, 'wb');
    if (!$handle) {
      return [false, "can not write $file"];
    }
    $progress ??= function () {};

    if (function_exists('curl_init')) {
      $curl = curl_init($url);
      curl_setopt_array($curl, [
        CURLOPT_FILE => $handle,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 30,
        CURLOPT_USERAGENT => 'cineva',
        CURLOPT_NOPROGRESS => false,
        // CURLOPT_PROGRESSFUNCTION exists on every PHP 8.x (XFERINFO only from 8.2)
        CURLOPT_PROGRESSFUNCTION => function ($c, $total, $done) use ($progress) {
          $progress((int) $done, (int) $total);
          return 0;
        },
      ]);
      $ok = curl_exec($curl);
      $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
      $error = curl_error($curl);
      curl_close($curl);
      fclose($handle);
      if ($ok === false || $status !== 200) {
        @unlink($part);
        return [false, 'can not be fetched (' . ($error ?: "HTTP $status") . "): $url"];
      }
    } else {
      fclose($handle);
      $data = @file_get_contents($url, false, stream_context_create(['http' => ['user_agent' => 'cineva', 'follow_location' => 1]]));
      if ($data === false) {
        @unlink($part);
        return [false, "can not be fetched (enable curl or openssl in php.ini): $url"];
      }
      file_put_contents($part, $data);
    }
    @unlink($file);
    rename($part, $file);
    return [true, null];
  }

  public static function unpack(string $archive, string $dir): array
  {
    try {
      if (str_ends_with(strtolower($archive), '.zip') && class_exists(\ZipArchive::class)) {
        $zip = new \ZipArchive();
        if ($zip->open($archive) !== true) {
          throw new \RuntimeException('not a valid zip');
        }
        $zip->extractTo($dir);
        $zip->close();
      } elseif (str_ends_with(strtolower($archive), '.zip')) {
        // no zip extension: Windows 10+ and macOS ship bsdtar, which reads zip too
        exec('tar -xf ' . escapeshellarg($archive) . ' -C ' . escapeshellarg($dir) . ' 2>&1', $out, $code);
        if ($code !== 0) {
          throw new \RuntimeException('enable the zip extension in php.ini (' . implode(' ', $out) . ')');
        }
      } elseif (str_ends_with(strtolower($archive), '.tar.xz')) {
        exec('tar -xJf ' . escapeshellarg($archive) . ' -C ' . escapeshellarg($dir) . ' 2>&1', $out, $code);
        if ($code !== 0) {
          throw new \RuntimeException('tar with xz support is required (' . implode(' ', $out) . ')');
        }
      } else {
        (new \PharData($archive))->extractTo($dir, null, true);
      }
      @unlink($archive);
      return [true, null];
    } catch (\Throwable $e) {
      return [false, 'can not unpack ' . basename($archive) . ': ' . $e->getMessage()];
    }
  }

  /** A console progress line for fetch(). */
  public static function bar(): callable
  {
    $last = -1;
    return function (int $done, int $total) use (&$last) {
      $pct = $total > 0 ? (int) floor($done / $total * 100) : 0;
      if ($pct !== $last) {
        $last = $pct;
        fwrite(STDOUT, sprintf("\r %3d%%  %.1fMB / %.1fMB   ", $pct, $done / 1048576, $total / 1048576));
        if ($pct === 100) {
          fwrite(STDOUT, PHP_EOL);
        }
      }
    };
  }
}
