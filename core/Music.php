<?php

namespace Orphic;

/**
 * Music
 *
 * Background music and sound effects from Openverse (api.openverse.org): an open search over
 * Jamendo, Freesound, ccMixter, Wikimedia and more, limited to free licenses that allow use in
 * videos — CC0, Public Domain Mark and CC BY (credit the artist). Two libraries, by kind:
 *   music   dist/assets/music/    background music (Music page, composition.audio)
 *   sound   dist/assets/sounds/   sound effects (Sound page, composition.sounds)
 * Each keeps the licenses in its library.json and is reused offline.
 */
class Music
{
  public const API = 'https://api.openverse.org/v1/audio/';

  /** Licenses that allow use in a video without asking: no NC (non-commercial) and no ND (no derivatives). */
  public const LICENSES = 'cc0,pdm,by';

  public const EXTENSIONS = ['mp3', 'ogg', 'oga', 'opus', 'wav', 'flac', 'm4a', 'aac', 'webm'];

  /**
   * The libraries: folder under dist/, the Openverse filter, the query when none is given.
   * Sound effects come from Freesound through Openverse: its records have no category, so `category=sound_effect`
   * finds nothing — the source filter does.
   */
  public const KINDS = [
    'music' => ['folder' => 'assets/music', 'filter' => ['category' => 'music'], 'query' => 'background music'],
    'sound' => ['folder' => 'assets/sounds', 'filter' => ['source' => 'freesound'], 'query' => 'whoosh'],
  ];

  /** Defaults of a background music track: quiet, looped, faded, ducked under the narration. */
  public const TRACK = ['volume' => 0.35, 'fadeIn' => 1.5, 'fadeOut' => 2.5, 'loop' => true, 'duck' => 0.35];

  public static function kind(string $kind): array
  {
    return self::KINDS[$kind] ?? throw new \InvalidArgumentException('kind must be one of: ' . implode(', ', array_keys(self::KINDS)));
  }

  public static function dir(string $kind = 'music'): string
  {
    $dir = Orphic::path('dist/' . self::kind($kind)['folder']);
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    return $dir;
  }

  /**
   * Search Openverse for music (or sound effects with $kind "sound"). $length: short (< 30 s), medium, long (> 10 min) or null.
   */
  public static function search(string $query, int $page = 1, ?string $length = null, string $kind = 'music'): array
  {
    $k = self::kind($kind);
    $params = $k['filter'] + [
      'q' => trim($query) !== '' ? trim($query) : $k['query'],
      'license' => self::LICENSES,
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
    $have = array_column(self::library($kind), 'file', 'id');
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

  /** Download a track from Openverse into the library of its kind (once). */
  public static function download(string $id, string $kind = 'music'): array
  {
    if (!preg_match('/^[0-9a-f-]{36}$/i', $id)) {
      throw new \InvalidArgumentException('Not an Openverse audio id');
    }
    foreach (self::library($kind) as $entry) {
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
    $folder = self::kind($kind)['folder'];
    $path = self::dir($kind) . '/' . $file;
    self::http($item['url'], $path);
    if (!is_file($path) || filesize($path) < 256) {
      @unlink($path);
      throw new \RuntimeException('The download failed or was empty');
    }
    $entry = ['file' => $file, 'src' => "$folder/$file", 'bytes' => filesize($path), 'added' => date('c')] + $item;
    $meta = self::meta($kind);
    $meta[$file] = $entry;
    self::saveMeta($meta, $kind);
    return $entry;
  }

  /** Every audio file of a library (dist/assets/music or dist/assets/sounds), with its license when it came from Openverse. */
  public static function library(string $kind = 'music'): array
  {
    $folder = self::kind($kind)['folder'];
    $dir = Orphic::path("dist/$folder");
    if (!is_dir($dir)) {
      return [];
    }
    $meta = self::meta($kind);
    $list = [];
    foreach (scandir($dir) as $file) {
      if (!in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::EXTENSIONS, true)) {
        continue;
      }
      $list[] = ($meta[$file] ?? ['id' => null, 'title' => pathinfo($file, PATHINFO_FILENAME), 'creator' => '', 'license' => 'your own file', 'credit' => null])
        + ['file' => $file, 'src' => "$folder/$file", 'bytes' => filesize("$dir/$file")];
    }
    return $list;
  }

  public static function remove(string $file, string $kind = 'music'): bool
  {
    $file = basename($file);
    $path = Orphic::path('dist/' . self::kind($kind)['folder'] . '/' . $file);
    $meta = self::meta($kind);
    unset($meta[$file]);
    self::saveMeta($meta, $kind);
    if (!is_file($path)) {
      return false;
    }
    @chmod($path, 0666); // Windows: a read-only flag blocks unlink; no warning in the JSON
    clearstatcache(true, $path);
    return @unlink($path) || !is_file($path);
  }

  /** Save an uploaded audio file (raw bytes) into a library (dist/assets/music or sounds), never overwriting. */
  public static function upload(string $name, string $bytes, string $kind = 'music'): array
  {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!in_array($ext, self::EXTENSIONS, true)) {
      throw new \InvalidArgumentException("Unsupported file type .$ext (audio only: " . implode(', ', self::EXTENSIONS) . ')');
    }
    if (strlen($bytes) < 256) {
      throw new \InvalidArgumentException('The file arrived empty (too large for the server?)');
    }
    $dir = self::dir($kind);
    $base = substr(Composition::slug(pathinfo($name, PATHINFO_FILENAME)) ?: 'audio', 0, 56);
    $file = "$base.$ext";
    for ($n = 2; is_file("$dir/$file"); $n++) {
      $file = "$base-$n.$ext";
    }
    file_put_contents("$dir/$file", $bytes);
    $folder = self::kind($kind)['folder'];
    $entry = ['file' => $file, 'src' => "$folder/$file", 'bytes' => strlen($bytes), 'added' => date('c'),
      'id' => null, 'title' => pathinfo($name, PATHINFO_FILENAME), 'creator' => '', 'license' => 'your own file', 'credit' => null];
    $meta = self::meta($kind);
    $meta[$file] = $entry;
    self::saveMeta($meta, $kind);
    return $entry;
  }

  /**
   * Bring an outside audio `src` into a library, so a composition can just name a link:
   *   "openverse:<id>"   downloaded from Openverse (title, creator, license kept)
   *   "https://…/x.mp3"  any direct file link (NCS, a CDN, your server…) — downloaded once, kept with its URL
   * Returns the library entry (src = assets/music/… or assets/sounds/…), or null when `src` is already local.
   * Whether the file may be used in a video is up to the video maker (see README, "Copyright").
   */
  public static function import(string $src, string $kind = 'music'): ?array
  {
    $src = trim($src);
    if (preg_match('/^openverse:([0-9a-f-]{36})$/i', $src, $m)) {
      return self::download($m[1], $kind);
    }
    if (stripos($src, 'openverse:') === 0) {
      throw new \InvalidArgumentException("$src: an Openverse id looks like openverse:2b6c8a1e-1234-4abc-9def-0123456789ab");
    }
    if (!preg_match('#^https?://#i', $src)) {
      return null;
    }
    foreach (self::library($kind) as $entry) {
      if (($entry['url'] ?? null) === $src) {
        return $entry; // imported before
      }
    }
    $cached = Media::local($src); // downloads once into dist/assets/media/remote/
    if (!$cached || Media::kind($cached) !== 'audio') {
      throw new \RuntimeException("$src is not a downloadable audio file (use a direct link to an MP3 / OGG / WAV / M4A, not a web page)");
    }
    $ext = strtolower(pathinfo($cached, PATHINFO_EXTENSION));
    $name = Composition::slug(pathinfo(rawurldecode(parse_url($src, PHP_URL_PATH) ?: ''), PATHINFO_FILENAME) ?: (parse_url($src, PHP_URL_HOST) ?: 'audio'));
    $file = substr($name, 0, 48) . '-' . substr(sha1($src), 0, 8) . '.' . $ext;
    $folder = self::kind($kind)['folder'];
    copy($cached, self::dir($kind) . '/' . $file);
    $entry = ['file' => $file, 'src' => "$folder/$file", 'bytes' => filesize(self::dir($kind) . '/' . $file), 'added' => date('c'),
      'id' => null, 'title' => pathinfo(rawurldecode(parse_url($src, PHP_URL_PATH) ?: $file), PATHINFO_FILENAME),
      'creator' => parse_url($src, PHP_URL_HOST) ?: '', 'license' => 'from a link', 'credit' => null, 'url' => $src];
    $meta = self::meta($kind);
    $meta[$file] = $entry;
    self::saveMeta($meta, $kind);
    return $entry;
  }

  /**
   * Import every outside src of a composition: `audio` into the music library, `sounds` into the sound library.
   * Returns [composition, notes]; a src that cannot be imported is kept as it is (with a note).
   */
  public static function importAll(array $c): array
  {
    $notes = [];
    foreach (['audio' => 'music', 'sounds' => 'sound'] as $key => $kind) {
      if (!is_array($c[$key] ?? null)) {
        continue;
      }
      foreach ($c[$key] as $k => $track) {
        $src = is_array($track) ? (string) ($track['src'] ?? '') : (string) $track;
        if (!preg_match('#^(https?://|openverse:)#i', trim($src))) {
          continue;
        }
        try {
          $entry = self::import($src, $kind);
        } catch (\Throwable $e) {
          $notes[] = $key . "[$k]: " . $e->getMessage();
          continue;
        }
        if (!$entry) {
          continue;
        }
        $track = is_array($track) ? $track : [];
        $track['src'] = $entry['src'];
        $track += array_filter(['title' => $entry['title'] ?? null, 'creator' => $entry['creator'] ?? null,
          'license' => $entry['license'] ?? null, 'credit' => $entry['credit'] ?? null, 'url' => $entry['url'] ?? ($entry['page'] ?? null)]);
        if ($key === 'sounds' && !isset($track['length']) && !empty($entry['duration'])) {
          $track['length'] = $entry['duration'];
        }
        $c[$key][$k] = $track;
      }
    }
    return [$c, $notes];
  }

  /**
   * Put a sound-effect library file on a saved composition, at a time on its timeline.
   * $options: start (seconds), scene (anchor: start counts from that scene), volume, trim, duration, fadeIn, fadeOut.
   */
  public static function sound(string $compositionId, string $file, array $options = []): array
  {
    $c = Store::get($compositionId);
    if (!$c) {
      throw new \InvalidArgumentException("Composition \"$compositionId\" not found");
    }
    $entry = null;
    foreach (self::library('sound') as $e) {
      if ($e['file'] === basename($file) || ($e['id'] ?? null) === $file) {
        $entry = $e;
      }
    }
    if (!$entry) {
      throw new \InvalidArgumentException("\"$file\" is not in the sound library");
    }
    $ids = array_column($c['sounds'] ?? [], 'id');
    $n = count($ids) + 1;
    while (in_array("sound-$n", $ids, true)) {
      $n++;
    }
    $sound = ['id' => "sound-$n", 'src' => $entry['src'], 'start' => 0.0];
    if (!empty($options['scene'])) {
      $sound['scene'] = (string) $options['scene'];
    }
    foreach (['start', 'volume', 'trim', 'duration', 'fadeIn', 'fadeOut'] as $key) {
      if (isset($options[$key]) && is_numeric($options[$key])) {
        $sound[$key] = (float) $options[$key];
      }
    }
    $sound += array_filter(['title' => $entry['title'] ?? null, 'length' => $entry['duration'] ?? null,
      'license' => $entry['license'] ?? null, 'credit' => $entry['credit'] ?? null, 'page' => $entry['page'] ?? null]);
    $c['sounds'] = array_values($c['sounds'] ?? []);
    $c['sounds'][] = $sound;
    [$saved, $errors] = Store::save($c);
    if ($errors) {
      throw new \RuntimeException(implode('; ', $errors));
    }
    return ['composition' => $saved, 'sound' => $sound];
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

  /** Credits for the music and sounds of a composition (CC BY needs them in the video or its description). */
  public static function credits(array $c): array
  {
    return array_values(array_unique(array_filter(array_map(fn($t) => $t['credit'] ?? null, array_merge($c['audio'] ?? [], $c['sounds'] ?? [])))));
  }

  private static function meta(string $kind = 'music'): array
  {
    $file = Orphic::path('dist/' . self::kind($kind)['folder'] . '/library.json');
    return is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
  }

  private static function saveMeta(array $meta, string $kind = 'music'): void
  {
    file_put_contents(self::dir($kind) . '/library.json', json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
  }

  /** GET a URL (JSON answer, or a file saved to $saveTo). */
  private static function http(string $url, ?string $saveTo = null): string
  {
    if (!function_exists('curl_init')) {
      $context = stream_context_create(['http' => ['header' => "User-Agent: Orphic/" . Orphic::VERSION . "\r\nAccept: application/json, audio/*\r\n", 'timeout' => 60, 'follow_location' => 1]]);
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
      CURLOPT_USERAGENT => 'Orphic/' . Orphic::VERSION,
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
