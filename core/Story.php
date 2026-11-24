<?php

namespace Orphic;

/**
 * Story
 *
 * The pre-production of a video, kept in storage/stories/<id>.json: the idea and script, the format,
 * the look, the music, and the scenes (what is said, what is seen, the first image/video). A person
 * writes it on the Story page or an AI fills it through MCP; `build()` turns it into a composition.
 */
class Story
{
  public const STATUSES = ['draft', 'ready', 'built'];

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
        'status' => $s['status'] ?? 'draft',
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
    return is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
  }

  /** Fill defaults so the story is complete and predictable. */
  public static function normalize(array $s): array
  {
    $s['id'] = Composition::slug($s['id'] ?? ($s['title'] ?? 'story'));
    $s['title'] = (string) ($s['title'] ?? $s['id']);
    $s['format'] = (string) ($s['format'] ?? 'landscape');
    $s['status'] = in_array($s['status'] ?? '', self::STATUSES, true) ? $s['status'] : 'draft';
    foreach (['logline', 'script', 'notes', 'theme', 'grade', 'voice', 'music'] as $key) {
      $s[$key] = isset($s[$key]) ? Composition::newlines((string) $s[$key]) : '';
    }
    $s['lang'] = (string) ($s['lang'] ?? 'id-ID');
    $s['scenes'] = array_values(array_map(function ($scene, $i) {
      $scene = is_array($scene) ? $scene : ['narration' => (string) $scene];
      return [
        'id' => Composition::slug($scene['id'] ?? ('scene-' . ($i + 1))),
        'title' => (string) ($scene['title'] ?? ''),
        'narration' => Composition::newlines((string) ($scene['narration'] ?? '')),
        'visual' => Composition::newlines((string) ($scene['visual'] ?? '')),
        'media' => (string) ($scene['media'] ?? ''),
        'template' => (string) ($scene['template'] ?? ''),
        'duration' => max(1, (float) ($scene['duration'] ?? 0) ?: self::guess($scene['narration'] ?? '')),
      ];
    }, $s['scenes'] ?? [], array_keys($s['scenes'] ?? [])));
    return $s;
  }

  public static function validate(array $s): array
  {
    $errors = [];
    if (!isset(Composition::FORMATS[$s['format']])) {
      $errors[] = 'format must be one of: ' . implode(', ', array_keys(Composition::FORMATS));
    }
    if ($s['theme'] !== '' && !in_array($s['theme'], Composition::THEMES, true)) {
      $errors[] = 'theme must be empty or one of: ' . implode(', ', Composition::THEMES);
    }
    if ($s['grade'] !== '' && $s['grade'] !== 'none' && !in_array($s['grade'], Composition::GRADES, true)) {
      $errors[] = 'grade must be empty or one of: ' . implode(', ', Composition::GRADES);
    }
    $ids = [];
    foreach ($s['scenes'] as $i => $scene) {
      if (isset($ids[$scene['id']])) {
        $errors[] = "scenes[$i].id \"{$scene['id']}\" is used more than once";
      }
      $ids[$scene['id']] = true;
      if ($scene['template'] !== '' && !isset(Composition::TEMPLATES[$scene['template']])) {
        $errors[] = "scenes[$i].template must be empty or one of: " . implode(', ', array_keys(Composition::TEMPLATES));
      }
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

  /**
   * A first composition from the story: one scene per story scene (its template, or a title over the
   * media), its narration, the story's look and music. An AI (or you) then polishes it in the Studio.
   */
  public static function build(array $s): array
  {
    $s = self::normalize($s);
    $c = [
      'id' => $s['composition'] ?? $s['id'],
      'title' => $s['title'],
      'format' => $s['format'],
      'fps' => 30,
      'theme' => $s['theme'] ?: 'midnight',
      'background' => '$bg',
      'overlay' => ['grain' => 0.05, 'vignette' => 0.45],
      'narrator' => ['engine' => 'edge', 'lang' => $s['lang'] ?: 'id-ID', 'voice' => $s['voice']],
      'scenes' => [],
      'audio' => [],
    ];
    if ($s['grade'] !== '' && $s['grade'] !== 'none') {
      $c['grade'] = $s['grade'];
    }
    $transitions = ['fade', 'slide-left', 'dip', 'wipe-right', 'zoom', 'circle'];
    foreach ($s['scenes'] as $i => $x) {
      $scene = ['id' => $x['id'], 'duration' => $x['duration'], 'elements' => []];
      if ($i > 0) {
        $scene['transition'] = ['type' => $transitions[$i % count($transitions)], 'duration' => 0.6];
      }
      if ($x['narration'] !== '') {
        $scene['narration'] = $x['narration'];
      }
      if ($x['media'] !== '') {
        $video = in_array(strtolower(pathinfo(parse_url($x['media'], PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)), Media::VIDEO, true);
        $scene['elements'][] = ['type' => $video ? 'video' : 'image', 'src' => $x['media'], 'x' => '50%', 'y' => '50%',
          'width' => '100%', 'height' => '100%', 'fit' => 'cover'] + ($video ? ['loop' => true] : ['animation' => ['scale' => [1.08, 1], 'duration' => $x['duration'], 'easing' => 'easeOutSine']]);
        $scene['elements'][] = ['type' => 'rect', 'x' => '50%', 'y' => '50%', 'width' => '100%', 'height' => '100%', 'fill' => '$bg/45'];
      } else {
        $scene['background'] = ['base' => '$bg', 'blobs' => ['$primary/45', '$accent/35']];
      }
      $template = $x['template'] ?: ($i === 0 ? 'title' : ($x['title'] !== '' ? 'title' : 'caption'));
      $scene['template'] = $template;
      $title = $x['title'] !== '' ? $x['title'] : ($i === 0 ? $s['title'] : '');
      match ($template) {
        'quote' => [$scene['text'], $scene['author']] = [$x['title'] ?: $x['narration'], ''],
        'caption' => $scene['text'] = $x['title'] ?: (self::short($x['narration']) ?: $s['title']),
        'list' => [$scene['title'], $scene['items']] = [$title, array_values(array_filter(array_map('trim', preg_split('/\R|;/', $x['visual'] ?: $x['narration']))))],
        'stat' => [$scene['value'], $scene['label']] = [(float) preg_replace('/[^\d.]/', '', $x['title']) ?: 100, $x['visual'] ?: $x['narration']],
        'credits' => [$scene['title'], $scene['lines']] = [$title ?: 'Credits', array_values(array_filter(array_map('trim', preg_split('/\R/', $x['visual'] ?: $x['narration']))))],
        'split' => [$scene['title'], $scene['text'], $scene['image']] = [$title ?: self::short($x['narration']), $x['visual'], $x['media']],
        default => [$scene['title'], $scene['subtitle']] = [$title ?: (self::short($x['narration']) ?: $s['title']), $i === 0 ? $s['logline'] : ''],
      };
      if ($template === 'split') {
        $scene['elements'] = []; // the split template places the media itself
      }
      $c['scenes'][] = $scene;
    }
    if ($s['music'] !== '' && Media::kind($s['music']) === 'audio') {
      $c['audio'][] = ['src' => $s['music'], 'music' => true, 'start' => 0] + Music::TRACK;
    }
    return $c;
  }

  private static function short(string $text, int $words = 7): string
  {
    $list = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);
    return implode(' ', array_slice($list, 0, $words)) . (count($list) > $words ? '…' : '');
  }

  private static function file(string $id): string
  {
    return self::root() . '/' . Composition::slug($id) . '.json';
  }
}
