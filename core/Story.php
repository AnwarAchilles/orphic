<?php

namespace Orphic;

/**
 * Story
 *
 * A script, not a composition: storage/stories/<id>.json holds what the writer wants — title, format, hook (the opening line),
 * voice (male|female), the script, notes for the AI, assets for the whole video, and scenes
 * (title, duration, narration, visual, assets). Nothing here is built automatically: an agent reads it
 * and writes the composition itself (following the recipes). `composition` only links the video made from it.
 */
class Story
{
  public const VOICES = ['', 'male', 'female'];

  public static function root(): string
  {
    $dir = Orphic::path('storage/stories');
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    return $dir;
  }

  public static function all(): array
  {
    $list = [];
    foreach (glob(self::root() . '/*.json') ?: [] as $file) {
      $s = json_decode((string) file_get_contents($file), true);
      if (!is_array($s)) {
        continue;
      }
      $list[] = [
        'id' => $s['id'] ?? basename($file, '.json'),
        'title' => $s['title'] ?? '',
        'format' => $s['format'] ?? 'landscape',
        'voice' => $s['voice'] ?? '',
        'scenes' => count($s['scenes'] ?? []),
        'duration' => self::duration($s),
        'composition' => $s['composition'] ?? null,
        'updated' => date('c', filemtime($file)),
      ];
    }
    usort($list, fn($a, $b) => strcmp($b['updated'], $a['updated']));
    return $list;
  }

  public static function get(string $id): ?array
  {
    $file = self::file($id);
    if (!is_file($file)) {
      return null;
    }
    $s = json_decode((string) file_get_contents($file), true);
    return is_array($s) ? self::normalize($s) : null;
  }

  /** Fill defaults so the story is complete and predictable (older stories: `media` / `music` → `assets`). */
  public static function normalize(array $s): array
  {
    $id = Composition::slug($s['id'] ?? ($s['title'] ?? 'story'));
    $voice = strtolower(trim((string) ($s['voice'] ?? '')));
    if (!in_array($voice, self::VOICES, true)) {
      $voice = str_contains($voice, 'female') ? 'female' : (str_contains($voice, 'male') ? 'male' : ''); // an old exact voice name → let the agent pick
    }
    $out = [
      'id' => $id,
      'title' => (string) ($s['title'] ?? $id),
      'format' => (string) ($s['format'] ?? 'landscape'),
      'voice' => $voice,
      'hook' => Composition::newlines(trim((string) ($s['hook'] ?? ''))),
      'script' => Composition::newlines((string) ($s['script'] ?? '')),
      'notes' => Composition::newlines((string) ($s['notes'] ?? '')),
      'assets' => self::assets($s['assets'] ?? [], $s['music'] ?? ''),
    ];
    if (!empty($s['composition'])) {
      $out['composition'] = (string) $s['composition'];
    }
    $out['scenes'] = array_values(array_map(function ($scene, $i) {
      $scene = is_array($scene) ? $scene : ['narration' => (string) $scene];
      return [
        'id' => Composition::slug($scene['id'] ?? ('scene-' . ($i + 1))),
        'title' => (string) ($scene['title'] ?? ''),
        'duration' => max(1, (float) ($scene['duration'] ?? 0) ?: self::guess($scene['narration'] ?? '')),
        'narration' => Composition::newlines((string) ($scene['narration'] ?? '')),
        'visual' => Composition::newlines((string) ($scene['visual'] ?? '')),
        'assets' => self::assets($scene['assets'] ?? [], $scene['media'] ?? ''),
      ];
    }, $s['scenes'] ?? [], array_keys($s['scenes'] ?? [])));
    return $out;
  }

  /** A clean list of asset paths / URLs (a list, lines of text, or {src} objects; `$old` = a legacy single field). */
  private static function assets(mixed $list, mixed $old = ''): array
  {
    $list = is_array($list) ? $list : (preg_split('/\R/', (string) $list) ?: []);
    if (is_string($old) && trim($old) !== '') {
      array_unshift($list, $old);
    }
    $list = array_map(fn($a) => trim(is_array($a) ? (string) ($a['src'] ?? '') : (string) $a), $list);
    return array_values(array_unique(array_filter($list, fn($a) => $a !== '')));
  }

  public static function validate(array $s): array
  {
    $errors = [];
    if (!isset(Composition::FORMATS[$s['format']])) {
      $errors[] = 'format must be one of: ' . implode(', ', array_keys(Composition::FORMATS));
    }
    if (!in_array($s['voice'], self::VOICES, true)) {
      $errors[] = 'voice must be empty, "male" or "female" (the agent picks the actual voice)';
    }
    $ids = [];
    foreach ($s['scenes'] as $i => $scene) {
      if (isset($ids[$scene['id']])) {
        $errors[] = "scenes[$i].id \"{$scene['id']}\" is used more than once";
      }
      $ids[$scene['id']] = true;
    }
    return $errors;
  }

  /** Save (create or replace). Returns [story, errors]; nothing is written when there are errors. */
  public static function save(array $story): array
  {
    $s = self::normalize($story);
    $errors = self::validate($s);
    if ($errors) {
      return [$s, $errors];
    }
    file_put_contents(self::file($s['id']), json_encode($s, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    return [$s, []];
  }

  public static function delete(string $id): bool
  {
    $file = self::file($id);
    return is_file($file) && unlink($file);
  }

  public static function duration(array $s): float
  {
    return round(array_sum(array_map(fn($x) => (float) ($x['duration'] ?? 0) ?: self::guess($x['narration'] ?? ''), $s['scenes'] ?? [])), 2);
  }

  /** A scene long enough for its narration (about 2.5 words per second) plus a breath. */
  public static function guess(string $narration): float
  {
    $words = str_word_count(preg_replace('/[^\pL\pN\s]/u', ' ', $narration) ?? '');
    $words = $words ?: count(preg_split('/\s+/u', trim($narration), -1, PREG_SPLIT_NO_EMPTY));
    return $words ? max(3, round($words / 2.5 + 1.2, 1)) : 4;
  }

  private static function file(string $id): string
  {
    return self::root() . '/' . Composition::slug($id) . '.json';
  }
}
