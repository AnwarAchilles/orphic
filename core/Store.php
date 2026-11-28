<?php

namespace Orphic;

/**
 * Store
 *
 * Compositions live as JSON files in storage/compositions/<id>.json.
 * Files are easy to diff, to commit and to hand to an AI — no database needed.
 */
class Store
{
  public static function root(): string
  {
    return Orphic::path('storage/compositions');
  }

  public static function all(): array
  {
    $list = [];
    foreach (glob(self::root() . '/*.json') ?: [] as $file) {
      $c = json_decode((string) file_get_contents($file), true);
      if (!is_array($c)) {
        continue;
      }
      $list[] = [
        'id'       => $c['id'] ?? basename($file, '.json'),
        'title'    => $c['title'] ?? '',
        'width'    => $c['width'] ?? null,
        'height'   => $c['height'] ?? null,
        'fps'      => $c['fps'] ?? null,
        'duration' => $c['duration'] ?? Composition::duration($c),
        'scenes'   => count($c['scenes'] ?? []),
        'updated'  => date('c', filemtime($file)),
      ];
    }
    usort($list, fn($a, $b) => strcmp($b['updated'], $a['updated']));
    return $list;
  }

  public static function has(string $id): bool
  {
    return is_file(self::file($id));
  }

  public static function get(string $id): ?array
  {
    $file = self::file($id);
    if (!is_file($file)) {
      return null;
    }
    $c = json_decode((string) file_get_contents($file), true);
    return is_array($c) ? Composition::withoutGoneVoices($c) : null;
  }

  /** Notes of the last save (links that could not be imported), for the API and MCP answers. */
  public static array $notes = [];

  /**
   * Import outside audio links (URL or "openverse:<id>") into the music / sound libraries, normalize,
   * validate and save. Returns [composition, errors]; nothing is written when errors exist.
   */
  public static function save(array $composition): array
  {
    [$composition, self::$notes] = Music::importAll($composition);
    $c = Composition::normalize($composition);
    $errors = Composition::validate($c);
    if ($errors) {
      return [$c, $errors];
    }
    $c = self::order($c);
    if (!is_dir(self::root())) {
      mkdir(self::root(), 0775, true);
    }
    file_put_contents(
      self::file($c['id']),
      json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n"
    );
    return [$c, []];
  }

  /**
   * The standard key order, at every level: plain values first, then objects, then lists.
   * Keys keep their order inside each group; nothing is added or dropped. Same rule as UI.order in index.js.
   */
  public static function order(array $v): array
  {
    if (array_is_list($v)) {
      return array_map(fn($x) => is_array($x) ? self::order($x) : $x, $v);
    }
    $group = [[], [], []];
    foreach ($v as $k => $x) {
      if (!is_array($x)) $group[0][$k] = $x;
      elseif ($x && !array_is_list($x)) $group[1][$k] = self::order($x);
      else $group[2][$k] = self::order($x);
    }
    return $group[0] + $group[1] + $group[2];
  }

  public static function delete(string $id): bool
  {
    $file = self::file($id);
    return is_file($file) && unlink($file);
  }

  public static function file(string $id): string
  {
    return self::root() . '/' . Composition::slug($id) . '.json';
  }
}
