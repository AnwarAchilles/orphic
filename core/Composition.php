<?php

namespace Cineva;

/**
 * Composition
 *
 * The single source of truth for the shape of a Cineva composition (schema v1).
 * The browser engine (public/assets/cineva/cineva.js) reads the same document;
 * this class normalizes it (fills defaults) and validates it, so every entrance —
 * the Studio, the HTTP API and the MCP server — speaks one language.
 */
class Composition
{
  public const SCHEMA = 'cineva/composition@1';

  public const ELEMENT_TYPES = ['text', 'rect', 'circle', 'line', 'image'];

  public const TRANSITIONS = ['none', 'fade', 'slide-left', 'slide-right', 'slide-up', 'slide-down', 'zoom'];

  public const EASINGS = [
    'linear',
    'easeInQuad', 'easeOutQuad', 'easeInOutQuad',
    'easeInCubic', 'easeOutCubic', 'easeInOutCubic',
    'easeInQuart', 'easeOutQuart', 'easeInOutQuart',
    'easeInExpo', 'easeOutExpo', 'easeInOutExpo',
    'easeInBack', 'easeOutBack', 'easeInOutBack',
    'easeOutElastic', 'easeOutBounce',
    'spring',
  ];

  /** Properties an animation may drive. */
  public const ANIMATABLE = [
    'x', 'y', 'width', 'height', 'opacity', 'rotation', 'scale', 'scaleX', 'scaleY',
    'radius', 'blur', 'fill', 'stroke', 'strokeWidth', 'color', 'fontSize',
    'x2', 'y2', 'progress', 'letterSpacing',
  ];

  /**
   * Narrator defaults. Engines:
   *   edge     Microsoft neural voices made by the server with edge-tts (portable Python, Rune Liberation)
   *   browser  the browser text-to-speech, recorded from the shared tab on the Narrator page
   */
  public const NARRATOR = ['engine' => 'edge', 'lang' => 'id-ID', 'voice' => '', 'rate' => 1.0, 'pitch' => 1.0, 'volume' => 1.0, 'delay' => 0.3];

  public const NARRATOR_ENGINES = ['edge', 'browser'];

  public const LIMITS = [
    'width'    => [16, 7680],
    'height'   => [16, 4320],
    'fps'      => [1, 120],
    'duration' => [0.04, 3600],
  ];

  /**
   * Fill every default so the document is complete and predictable.
   */
  public static function normalize(array $c): array
  {
    $c['schema']     = self::SCHEMA;
    $c['id']         = self::slug($c['id'] ?? ($c['title'] ?? 'untitled'));
    $c['title']      = (string) ($c['title'] ?? $c['id']);
    $c['width']      = (int) ($c['width'] ?? 1920);
    $c['height']     = (int) ($c['height'] ?? 1080);
    $c['fps']        = (int) ($c['fps'] ?? 30);
    $c['background'] = (string) ($c['background'] ?? '#000000');
    $c['fonts']      = array_values($c['fonts'] ?? []);
    $c['audio']      = array_values($c['audio'] ?? []);
    $c['scenes']     = array_values($c['scenes'] ?? []);
    $c['narrator']   = array_merge(self::NARRATOR, is_array($c['narrator'] ?? null) ? $c['narrator'] : []);

    foreach ($c['scenes'] as $i => $scene) {
      $scene = is_array($scene) ? $scene : [];
      $scene['id']       = (string) ($scene['id'] ?? 'scene-' . ($i + 1));
      $scene['duration'] = (float) ($scene['duration'] ?? 3);
      $scene['elements'] = array_values($scene['elements'] ?? []);
      if (isset($scene['transition']) && is_string($scene['transition'])) {
        $scene['transition'] = ['type' => $scene['transition']];
      }
      if (isset($scene['transition'])) {
        $scene['transition']['type']     = $scene['transition']['type'] ?? 'fade';
        $scene['transition']['duration'] = (float) ($scene['transition']['duration'] ?? 0.5);
      }
      if (isset($scene['narration'])) {
        $scene['narration'] = self::narration($scene['narration'], $c['narrator']);
        if ($scene['narration'] === null) {
          unset($scene['narration']);
        }
      }
      foreach ($scene['elements'] as $j => $el) {
        $el = is_array($el) ? $el : [];
        $el['id'] = (string) ($el['id'] ?? $scene['id'] . '-' . ($el['type'] ?? 'el') . '-' . ($j + 1));
        $el['start'] = (float) ($el['start'] ?? 0);
        if (isset($el['animation']) && self::isAssoc($el['animation'])) {
          $el['animation'] = [$el['animation']]; // one animation is a list of one
        }
        $el['animation'] = array_values($el['animation'] ?? []);
        $scene['elements'][$j] = $el;
      }
      $c['scenes'][$i] = $scene;
    }

    foreach ($c['audio'] as $k => $track) {
      $track = is_array($track) ? $track : ['src' => (string) $track];
      $track['start']  = (float) ($track['start'] ?? 0);
      $track['volume'] = (float) ($track['volume'] ?? 1);
      $c['audio'][$k] = $track;
    }

    $c['duration'] = self::duration($c);
    return $c;
  }

  /**
   * Validate a (normalized) composition. Returns a list of readable errors; empty means valid.
   */
  public static function validate(array $c): array
  {
    $errors = [];
    $range = function (string $path, $value, string $limit) use (&$errors) {
      [$min, $max] = self::LIMITS[$limit];
      if (!is_numeric($value) || $value < $min || $value > $max) {
        $errors[] = "$path must be a number between $min and $max";
      }
    };

    $range('width', $c['width'] ?? null, 'width');
    $range('height', $c['height'] ?? null, 'height');
    $range('fps', $c['fps'] ?? null, 'fps');
    if (($c['width'] ?? 0) % 2 || ($c['height'] ?? 0) % 2) {
      $errors[] = 'width and height must be even numbers (required by H.264 encoding)';
    }
    if (empty($c['scenes'])) {
      $errors[] = 'scenes must contain at least one scene';
    }

    $ids = [];
    foreach ($c['scenes'] ?? [] as $i => $scene) {
      $p = "scenes[$i]";
      $range("$p.duration", $scene['duration'] ?? null, 'duration');
      if (isset($ids[$scene['id']])) {
        $errors[] = "$p.id \"{$scene['id']}\" is used more than once";
      }
      $ids[$scene['id']] = true;

      if (isset($scene['transition'])) {
        $t = $scene['transition'];
        if (!in_array($t['type'], self::TRANSITIONS, true)) {
          $errors[] = "$p.transition.type must be one of: " . implode(', ', self::TRANSITIONS);
        }
        // the first scene has nothing to transition from: it enters over the composition background
        if ($t['duration'] < 0 || $t['duration'] > $scene['duration']) {
          $errors[] = "$p.transition.duration must be between 0 and the scene duration";
        }
      }

      foreach ($scene['elements'] ?? [] as $j => $el) {
        $q = "$p.elements[$j]";
        $type = $el['type'] ?? null;
        if (!in_array($type, self::ELEMENT_TYPES, true)) {
          $errors[] = "$q.type must be one of: " . implode(', ', self::ELEMENT_TYPES);
          continue;
        }
        if ($type === 'text' && !isset($el['content'])) {
          $errors[] = "$q.content is required for a text element";
        }
        if ($type === 'image' && empty($el['src'])) {
          $errors[] = "$q.src is required for an image element";
        }
        if (isset($el['duration']) && (!is_numeric($el['duration']) || $el['duration'] <= 0)) {
          $errors[] = "$q.duration must be a positive number (seconds)";
        }
        foreach ($el['animation'] ?? [] as $k => $anim) {
          $r = "$q.animation[$k]";
          if (!is_array($anim)) {
            $errors[] = "$r must be an object";
            continue;
          }
          if (isset($anim['easing']) && !in_array($anim['easing'], self::EASINGS, true)) {
            $errors[] = "$r.easing must be one of: " . implode(', ', self::EASINGS);
          }
          $driven = 0;
          foreach ($anim as $prop => $value) {
            if (in_array($prop, ['duration', 'delay', 'easing', 'spring', 'loop', 'yoyo'], true)) {
              continue;
            }
            if (!in_array($prop, self::ANIMATABLE, true)) {
              $errors[] = "$r.$prop is not animatable (use: " . implode(', ', self::ANIMATABLE) . ')';
              continue;
            }
            if (!is_array($value) || count($value) < 2) {
              $errors[] = "$r.$prop must be a list of at least two values, e.g. [0, 1]";
            }
            $driven++;
          }
          if ($driven === 0) {
            $errors[] = "$r drives no property";
          }
        }
      }
    }

    foreach ($c['scenes'] ?? [] as $i => $scene) {
      if (!isset($scene['narration'])) {
        continue;
      }
      $n = self::voiceOf($scene['narration'], $c['narrator'] ?? self::NARRATOR) + $scene['narration'];
      if (!in_array($n['engine'], self::NARRATOR_ENGINES, true)) {
        $errors[] = "scenes[$i].narration.engine must be one of: " . implode(', ', self::NARRATOR_ENGINES);
      }
      if (trim($n['text']) === '') {
        $errors[] = "scenes[$i].narration.text is required";
      }
      if (($n['rate'] ?? 1) < 0.1 || ($n['rate'] ?? 1) > 10) {
        $errors[] = "scenes[$i].narration.rate must be between 0.1 and 10";
      }
      if (($n['pitch'] ?? 1) < 0 || ($n['pitch'] ?? 1) > 2) {
        $errors[] = "scenes[$i].narration.pitch must be between 0 and 2";
      }
      if (($n['volume'] ?? 1) < 0 || ($n['volume'] ?? 1) > 1) {
        $errors[] = "scenes[$i].narration.volume must be between 0 and 1";
      }
    }

    foreach ($c['audio'] ?? [] as $k => $track) {
      if (empty($track['src'])) {
        $errors[] = "audio[$k].src is required";
      }
    }

    return $errors;
  }

  /**
   * Fill a scene narration from the composition narrator. A generated voice file (src)
   * is kept only while text and voice settings still match the hash it was made from.
   */
  public static function narration($n, array $narrator): ?array
  {
    if (is_string($n)) {
      $n = ['text' => $n];
    }
    if (!is_array($n)) {
      return null;
    }
    $n['text'] = (string) ($n['text'] ?? '');
    if (isset($n['src']) && ($n['hash'] ?? '') !== self::narrationHash(self::voiceOf($n, $narrator))) {
      unset($n['src'], $n['hash'], $n['length'], $n['lead']); // the text or the voice changed: generate it again
    }
    return $n;
  }

  /** The settings a narration is spoken with: its own, else the composition narrator's. */
  public static function voiceOf(array $n, array $narrator): array
  {
    $v = ['text' => (string) ($n['text'] ?? '')];
    foreach (self::NARRATOR as $key => $default) {
      $value = $n[$key] ?? $narrator[$key] ?? $default;
      $v[$key] = is_float($default) ? (float) $value : (string) $value;
    }
    return $v;
  }

  /** Same recipe as Cineva.narrationHash() in the browser: sha256 of engine|text|voice|lang|rate|pitch, 16 hex. */
  public static function narrationHash(array $n): string
  {
    $num = fn($v) => rtrim(rtrim(number_format((float) $v, 4, '.', ''), '0'), '.');
    return substr(hash('sha256', implode('|', [$n['engine'] ?? 'edge', $n['text'] ?? '', $n['voice'] ?? '', $n['lang'] ?? '',
      $num($n['rate'] ?? 1), $num($n['pitch'] ?? 1)])), 0, 16);
  }

  /** Generated narrations as audio tracks (start = scene start + delay), for FFmpeg and the player. */
  public static function narrationTracks(array $c): array
  {
    $tracks = [];
    $at = 0.0;
    foreach ($c['scenes'] ?? [] as $scene) {
      $n = $scene['narration'] ?? null;
      if ($n && !empty($n['src'])) {
        $v = self::voiceOf($n, $c['narrator'] ?? self::NARRATOR);
        // the recording starts `lead` seconds before the voice: shift it so the voice lands at scene start + delay
        $start = $at + $v['delay'] - (float) ($n['lead'] ?? 0);
        $tracks[] = ['src' => $n['src'], 'start' => max(0, $start), 'trim' => max(0, -$start), 'volume' => $v['volume']];
      }
      $at += (float) ($scene['duration'] ?? 0);
    }
    return $tracks;
  }

  /** Things worth fixing that do not block saving (e.g. a voice longer than its scene). */
  public static function warnings(array $c): array
  {
    $warnings = [];
    foreach ($c['scenes'] ?? [] as $i => $scene) {
      $n = $scene['narration'] ?? null;
      if (!$n || !isset($n['length'])) {
        continue;
      }
      $delay = self::voiceOf($n, $c['narrator'] ?? self::NARRATOR)['delay'];
      if ($delay + $n['length'] > $scene['duration'] + 0.05) {
        $warnings[] = sprintf('Scene "%s" (%ss) is shorter than its voice (%.1fs + %.1fs delay) — make the scene longer or the text shorter',
          $scene['id'], $scene['duration'], $n['length'], $delay);
      }
    }
    return $warnings;
  }

  /** Total duration in seconds (scenes play one after another). */
  public static function duration(array $c): float
  {
    $total = 0.0;
    foreach ($c['scenes'] ?? [] as $scene) {
      $total += (float) ($scene['duration'] ?? 0);
    }
    return round($total, 4);
  }

  public static function frames(array $c): int
  {
    return (int) ceil(self::duration($c) * (int) ($c['fps'] ?? 30));
  }

  public static function slug(string $value): string
  {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    $value = trim($value, '-');
    return $value !== '' ? substr($value, 0, 64) : 'untitled';
  }

  /**
   * A compact, human- and AI-readable description of the schema.
   * Served by the MCP tool `cineva_schema` and the resource `cineva://schema`.
   */
  public static function describe(): array
  {
    return [
      'schema' => self::SCHEMA,
      'summary' => 'A video is a list of scenes played one after another. Each scene holds elements drawn on a canvas; '
        . 'element properties can be animated over time. Times are in seconds, relative to the scene (element.start) '
        . 'or to the element (animation.delay). Positions accept pixels (960) or percentages of the frame ("50%").',
      'composition' => [
        'id' => 'string slug (optional, derived from title)',
        'title' => 'string',
        'width' => 'int, default 1920 (even)',
        'height' => 'int, default 1080 (even)',
        'fps' => 'int 1-120, default 30',
        'background' => 'CSS color, default #000000',
        'fonts' => 'list of {family, src} web fonts (src relative to public/ or URL), optional',
        'scenes' => 'list of scenes (required)',
        'audio' => 'list of {src, start, volume, fadeIn, fadeOut, trim}, optional; src relative to public/',
        'narrator' => 'defaults for every scene narration: {engine: "edge" (Microsoft neural voices: "id-ID-GadisNeural", "id-ID-ArdiNeural", …) '
          . 'or "browser" (a browser voice, recorded by the user), lang: "id-ID", voice: "", rate: 1, pitch: 1, volume: 1, delay: 0.3}',
      ],
      'scene' => [
        'id' => 'string',
        'duration' => 'seconds (required)',
        'background' => 'CSS color or {"gradient": ["#111", "#333"], "angle": 135}',
        'transition' => '{type: ' . implode('|', self::TRANSITIONS) . ', duration: seconds} — how this scene enters',
        'elements' => 'list of elements, drawn in order (later = on top)',
        'narration' => 'voice-over text: "text" or {text, engine, voice, lang, rate, pitch, volume, delay}. Keep it short enough for the scene '
          . '(about 2.5 words per second). Engine "edge" voices are made with cineva_generate_narration; "browser" voices are recorded on the Narrator page',
      ],
      'element' => [
        'type' => implode('|', self::ELEMENT_TYPES),
        'common' => 'id, x, y, start, duration, opacity (0-1), rotation (deg), scale, scaleX, scaleY, blur (px), '
          . 'shadow {color, blur, x, y}, anchor ("center"|"top-left"), animation',
        'text' => 'content, color, fontSize, fontFamily, fontWeight, align (left|center|right), lineHeight, maxWidth, letterSpacing',
        'rect' => 'width, height, fill, stroke, strokeWidth, radius',
        'circle' => 'radius, fill, stroke, strokeWidth',
        'line' => 'x, y, x2, y2, stroke, strokeWidth, progress (0-1 draws the line partially)',
        'image' => 'src, width, height, fit (cover|contain|fill), radius',
      ],
      'animation' => [
        'shape' => 'object or list of objects: { <property>: [from, ..., to], duration, delay, easing, spring }',
        'properties' => self::ANIMATABLE,
        'easing' => self::EASINGS,
        'spring' => '{stiffness: 100, damping: 12, mass: 1} when easing is "spring"',
        'notes' => 'Values with more than two entries become evenly spaced keyframes. Colors interpolate as hex. '
          . 'Before an animation starts the element holds the first value; after it ends, the last value.',
      ],
      'example' => self::example(),
    ];
  }

  public static function example(): array
  {
    return [
      'id' => 'hello-cineva',
      'title' => 'Hello Cineva',
      'width' => 1280,
      'height' => 720,
      'fps' => 30,
      'background' => '#0b0b12',
      'scenes' => [
        [
          'id' => 'intro',
          'duration' => 3,
          'background' => ['gradient' => ['#101030', '#5DA6E0'], 'angle' => 135],
          'elements' => [
            [
              'type' => 'text', 'content' => 'Hello, World!', 'x' => '50%', 'y' => '50%',
              'fontSize' => 96, 'fontWeight' => 800, 'color' => '#ffffff',
              'animation' => [
                ['opacity' => [0, 1], 'y' => ['56%', '50%'], 'duration' => 1, 'easing' => 'easeOutCubic'],
              ],
            ],
          ],
        ],
      ],
    ];
  }

  private static function isAssoc($value): bool
  {
    return is_array($value) && $value !== [] && array_keys($value) !== range(0, count($value) - 1);
  }
}
