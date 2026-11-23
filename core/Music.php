<?php

namespace Cineva;

/**
 * Music
 *
 * Background music from Openverse (api.openverse.org): an open search over Jamendo, Freesound,
 * ccMixter, Wikimedia and more, limited to free licenses that allow use in videos —
 * CC0, Public Domain Mark and CC BY (credit the artist). Downloaded tracks are kept in
 * public/assets/music/ with their license in library.json, and reused offline.
 */
class Music
{
  public const API = 'https://api.openverse.org/v1/audio/';

  /** Licenses that allow use in a video without asking: no NC (non-commercial) and no ND (no derivatives). */
  public const LICENSES = 'cc0,pdm,by';

  public const EXTENSIONS = ['mp3', 'ogg', 'oga', 'opus', 'wav', 'flac', 'm4a', 'aac', 'webm'];

  /** Defaults of a background music track: quiet, looped, faded, ducked under the narration. */
  public const TRACK = ['volume' => 0.35, 'fadeIn' => 1.5, 'fadeOut' => 2.5, 'loop' => true, 'duck' => 0.35];

  public static function dir(): string
  {
    $dir = Cineva::path('public/assets/music');
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    return $dir;
  }

  /**
   * Search Openverse for music. $length: short (< 30 s), medium, long (> 10 min) or null.
   */
  public static function search(string $query, int $page = 1, ?string $length = null): array
  {
    $params = [
      'q' => trim($query) !== '' ? trim($query) : 'background music',
      'license' => self::LICENSES,
      'category' => 'music',
      'page_size' => 20,
      'page' => max(1, $page),
      'mature' => 'false',
    ];
    if (in_array($length, ['short', 'medium', 'long'], true)) {
      $params['length'] = $length;
    }
    $json = json_decode(self::http(self::API . '?' . http_build_query($params)), true);
    if (!is_array($json) || !isset($json['results'])) {
      throw new \RuntimeException('Openverse answered something unexpected: ' . substr((string) json_encode($json), 0, 200));
    }
    $have = array_column(self::library(), 'file', 'id');
    return [
      'query' => $params['q'],
      'page' => $params['page'],
      'pages' => (int) ($json['page_count'] ?? 1),
      'total' => (int) ($json['result_count'] ?? 0),
      'results' => array_map(function ($r) use ($have) {
        $item = self::item($r);
        $item['file'] = $have[$item['id']] ?? null;
        return $item;
      }, $json['results']),
    ];
  }

  /** The useful part of an Openverse audio record. */
  public static function item(array $r): array
  {
    $license = strtoupper((string) ($r['license'] ?? ''));
    $label = match ($license) {
      'CC0' => 'CC0 (public domain)',
      'PDM' => 'Public Domain',
      default => 'CC ' . $license . (isset($r['license_version']) ? ' ' . $r['license_version'] : ''),
    };
    return [
      'id' => (string) ($r['id'] ?? ''),
      'title' => trim((string) ($r['title'] ?? 'Untitled')),
      'creator' => trim((string) ($r['creator'] ?? 'Unknown')),
      'license' => $label,
      'licenseUrl' => (string) ($r['license_url'] ?? ''),
      'credit' => in_array($license, ['CC0', 'PDM'], true) ? null : (string) ($r['attribution'] ?? ''),
      'duration' => isset($r['duration']) ? round($r['duration'] / 1000, 1) : null,
      'url' => (string) ($r['url'] ?? ''),
      'page' => (string) ($r['foreign_landing_url'] ?? ''),
      'source' => (string) ($r['source'] ?? $r['provider'] ?? ''),
      'genres' => array_values(array_slice((array) ($r['genres'] ?? []), 0, 4)),
      'tags' => array_values(array_slice(array_map(fn($t) => is_array($t) ? ($t['name'] ?? '') : (string) $t, (array) ($r['tags'] ?? [])), 0, 6)),
      'filetype' => strtolower((string) ($r['filetype'] ?? '')),
    ];
  }

  /** Download a track from Openverse into the library (once). */
  public static function download(string $id): array
  {
    if (!preg_match('/^[0-9a-f-]{36}$/i', $id)) {
      throw new \InvalidArgumentException('Not an Openverse audio id');
    }
    foreach (self::library() as $entry) {
      if (($entry['id'] ?? '') === $id) {
        return $entry;
      }
    }
    $item = self::item(json_decode(self::http(self::API . $id . '/'), true) ?: []);
    if ($item['url'] === '') {
      throw new \RuntimeException('This track has no downloadable file');
    }
    $ext = in_array($item['filetype'], self::EXTENSIONS, true) ? $item['filetype']
      : (in_array($e = strtolower(pathinfo(parse_url($item['url'], PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)), self::EXTENSIONS, true) ? $e : 'mp3');
    $name = Composition::slug($item['creator'] . '-' . $item['title']);
    $file = substr($name, 0, 48) . '-' . substr($id, 0, 8) . '.' . $ext;
    $path = self::dir() . '/' . $file;
    self::http($item['url'], $path);
    if (!is_file($path) || filesize($path) < 1024) {
      @unlink($path);
      throw new \RuntimeException('The download failed or was empty');
    }
    $entry = ['file' => $file, 'src' => 'assets/music/' . $file, 'bytes' => filesize($path), 'added' => date('c')] + $item;
    $meta = self::meta();
    $meta[$file] = $entry;
    self::saveMeta($meta);
    return $entry;
  }

  /** Every audio file in public/assets/music, with its license when it came from Openverse. */
  public static function library(): array
  {
    $dir = Cineva::path('public/assets/music');
    if (!is_dir($dir)) {
      return [];
    }
    $meta = self::meta();
    $list = [];
    foreach (scandir($dir) as $file) {
      if (!in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::EXTENSIONS, true)) {
        continue;
      }
      $list[] = ($meta[$file] ?? ['id' => null, 'title' => pathinfo($file, PATHINFO_FILENAME), 'creator' => '', 'license' => 'your own file', 'credit' => null])
        + ['file' => $file, 'src' => 'assets/music/' . $file, 'bytes' => filesize("$dir/$file")];
    }
    return $list;
  }

  public static function remove(string $file): bool
  {
    $file = basename($file);
    $path = Cineva::path('public/assets/music/' . $file);
    $meta = self::meta();
    unset($meta[$file]);
    self::saveMeta($meta);
    return is_file($path) && unlink($path);
  }

  /**
   * Put a library track on a saved composition as its background music (replacing the previous one).
   * $options: volume, fadeIn, fadeOut, loop, duck, start, trim.
   */
  public static function use(string $compositionId, string $file, array $options = []): array
  {
    $c = Store::get($compositionId);
    if (!$c) {
      throw new \InvalidArgumentException("Composition \"$compositionId\" not found");
    }
    $entry = null;
    foreach (self::library() as $e) {
      if ($e['file'] === basename($file) || ($e['id'] ?? null) === $file) {
        $entry = $e;
      }
    }
    if (!$entry) {
      throw new \InvalidArgumentException("\"$file\" is not in the music library");
    }
    $track = ['src' => $entry['src'], 'music' => true, 'start' => 0.0] + self::TRACK;
    foreach (['volume', 'fadeIn', 'fadeOut', 'duck', 'start', 'trim'] as $key) {
      if (isset($options[$key]) && is_numeric($options[$key])) {
        $track[$key] = (float) $options[$key];
      }
    }
    if (isset($options['loop'])) {
      $track['loop'] = (bool) $options['loop'];
    }
    $track += array_filter(['title' => $entry['title'] ?? null, 'creator' => $entry['creator'] ?? null,
      'license' => $entry['license'] ?? null, 'credit' => $entry['credit'] ?? null, 'page' => $entry['page'] ?? null]);
    $c['audio'] = array_values(array_filter($c['audio'] ?? [], fn($t) => empty($t['music'])));
    array_unshift($c['audio'], $track);
    [$saved, $errors] = Store::save($c);
    if ($errors) {
      throw new \RuntimeException(implode('; ', $errors));
    }
    return ['composition' => $saved, 'track' => $track];
  }

  /** Credits for the music of a composition (CC BY needs them in the video or its description). */
  public static function credits(array $c): array
  {
    return array_values(array_filter(array_map(fn($t) => $t['credit'] ?? null, $c['audio'] ?? [])));
  }

  private static function meta(): array
  {
    $file = Cineva::path('public/assets/music/library.json');
    return is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
  }

  private static function saveMeta(array $meta): void
  {
    file_put_contents(self::dir() . '/library.json', json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
  }

  /** GET a URL (JSON answer, or a file saved to $saveTo). */
  private static function http(string $url, ?string $saveTo = null): string
  {
    if (!function_exists('curl_init')) {
      $context = stream_context_create(['http' => ['header' => "User-Agent: Cineva/" . Cineva::VERSION . "\r\nAccept: application/json, audio/*\r\n", 'timeout' => 60, 'follow_location' => 1]]);
      $data = @file_get_contents($url, false, $context);
      if ($data === false) {
        throw new \RuntimeException("Could not reach $url (enable the PHP curl extension for better errors)");
      }
      if ($saveTo) {
        file_put_contents($saveTo, $data);
      }
      return $saveTo ? '' : $data;
    }
    $curl = curl_init($url);
    $out = $saveTo ? fopen($saveTo . '.part', 'wb') : null;
    curl_setopt_array($curl, [
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_MAXREDIRS => 6,
      CURLOPT_CONNECTTIMEOUT => 10,
      CURLOPT_TIMEOUT => $saveTo ? 300 : 30,
      CURLOPT_USERAGENT => 'Cineva/' . Cineva::VERSION,
      CURLOPT_HTTPHEADER => ['Accept: application/json, audio/*, */*'],
    ] + ($out ? [CURLOPT_FILE => $out] : [CURLOPT_RETURNTRANSFER => true]));
    $data = curl_exec($curl);
    $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    if ($out) {
      fclose($out);
    }
    if ($data === false || $code >= 400) {
      if ($saveTo) {
        @unlink($saveTo . '.part');
      }
      $hint = str_contains($error, 'SSL') || str_contains($error, 'certificate') ? ' — set curl.cainfo in php.ini (see README, Troubleshooting)' : '';
      throw new \RuntimeException(($error ?: "HTTP $code") . " ($url)$hint");
    }
    if ($saveTo) {
      rename($saveTo . '.part', $saveTo);
      return '';
    }
    return (string) $data;
  }
}
