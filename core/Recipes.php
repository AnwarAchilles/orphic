<?php

namespace Orphic;

/**
 * Recipes
 *
 * The cookbook: storage/examples/recipe-*.json are working compositions that each teach one technique,
 * from the basics (01) to a full video (10). Every one carries a "recipe" block the engine ignores:
 *   "recipe": { "level": 1, "teaches": "…", "use_when": "…", "steps": ["1. …", "2. …"] }
 * An AI reads the closest recipe (MCP orphic_recipes / orphic://recipes/{id}), follows its steps and copies its
 * patterns — so even a modest model gets the basics right before it gets creative.
 */
class Recipes
{
  public static function dir(): string
  {
    return Orphic::path('storage/examples');
  }

  /** Every recipe, short: id, title, level, teaches, use_when, steps. */
  public static function all(): array
  {
    $list = [];
    foreach (glob(self::dir() . '/recipe-*.json') ?: [] as $file) {
      $c = json_decode((string) file_get_contents($file), true);
      if (!is_array($c) || !is_array($c['recipe'] ?? null)) {
        continue;
      }
      $r = $c['recipe'];
      $list[] = [
        'id' => $c['id'] ?? basename($file, '.json'),
        'title' => $c['title'] ?? '',
        'level' => (int) ($r['level'] ?? 0),
        'teaches' => (string) ($r['teaches'] ?? ''),
        'use_when' => (string) ($r['use_when'] ?? ''),
        'steps' => array_values((array) ($r['steps'] ?? [])),
        'format' => $c['format'] ?? null,
      ];
    }
    usort($list, fn($a, $b) => [$a['level'], $a['id']] <=> [$b['level'], $b['id']]);
    return $list;
  }

  /** One recipe: the whole composition (with its recipe block). */
  public static function get(string $id): ?array
  {
    $file = self::dir() . '/' . Composition::slug($id) . '.json';
    if (!is_file($file)) {
      return null;
    }
    $c = json_decode((string) file_get_contents($file), true);
    return is_array($c) && isset($c['recipe']) ? $c : null;
  }

  /** Recipes whose title / teaches / use_when / steps mention a word. */
  public static function find(string $topic): array
  {
    $words = array_filter(preg_split('/\W+/u', strtolower($topic)));
    if (!$words) {
      return self::all();
    }
    return array_values(array_filter(self::all(), function ($r) use ($words) {
      $hay = strtolower($r['title'] . ' ' . $r['teaches'] . ' ' . $r['use_when'] . ' ' . implode(' ', $r['steps']));
      foreach ($words as $w) {
        if (str_contains($hay, $w)) {
          return true;
        }
      }
      return false;
    }));
  }
}
