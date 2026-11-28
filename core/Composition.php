<?php

namespace Orphic;

/**
 * Composition
 *
 * The single source of truth for the shape of a Orphic composition (schema v1).
 * The browser engine (dist/assets/orphic/orphic.js) reads the same document;
 * this class normalizes it (fills defaults) and validates it, so every entrance —
 * the Studio, the HTTP API and the MCP server — speaks one language.
 */
class Composition
{
  public const SCHEMA = 'orphic/composition@1';

  public const ELEMENT_TYPES = ['text', 'rect', 'circle', 'polygon', 'star', 'line', 'path', 'image', 'video', 'particles', 'html', 'svg', 'three'];

  public const TRANSITIONS = [
    'none', 'fade', 'slide-left', 'slide-right', 'slide-up', 'slide-down', 'zoom', 'zoom-out',
    'wipe-left', 'wipe-right', 'wipe-up', 'wipe-down', 'circle', 'blur', 'flash', 'dip',
  ];

  /** Built-in themes (palette + fonts), mirrored by THEMES in orphic.js. Colors: bg surface primary accent text muted. */
  public const THEMES = ['midnight', 'sunset', 'neon', 'paper', 'ocean', 'mono'];

  public const THEME_TOKENS = ['bg', 'surface', 'primary', 'accent', 'text', 'muted', 'display', 'body'];

  /** Motion presets for `in` / `out` (mirrors PRESETS in orphic.js). */
  public const PRESETS = [
    'fade', 'fade-up', 'fade-down', 'fade-left', 'fade-right', 'pop', 'zoom-in', 'zoom-out', 'blur-in',
    'rise', 'drop', 'spin-in', 'flip-x', 'flip-y', 'stretch', 'elastic',
    'mask-up', 'mask-down', 'mask-left', 'mask-right', 'wipe', 'wipe-left', 'wipe-up', 'wipe-down',
    'typewriter', 'glitch',
  ];

  /** Looping motion for `loop` (mirrors LOOPS in orphic.js). */
  public const LOOPS = ['float', 'bounce', 'pulse', 'breathe', 'spin', 'wobble', 'sway', 'wave', 'shake', 'flicker'];

  public const SPLITS = ['letter', 'word', 'line'];

  /** `clip` shapes (mirror clipPath() in orphic.js; "text" draws the element inside the letters). */
  public const CLIP_SHAPES = ['circle', 'ellipse', 'rounded', 'polygon', 'star', 'path', 'text'];

  /**
   * Scene templates (mirror TEMPLATES in orphic.js): template => [required field, other fields].
   * The engine lays them out on the grid for the format and colours them with the theme.
   */
  public const TEMPLATES = [
    'title'       => ['title', 'kicker, subtitle'],
    'lower-third' => ['title', 'subtitle (name + role over footage)'],
    'quote'       => ['text', 'author'],
    'list'        => ['items', 'title (items: up to 6 strings)'],
    'stat'        => ['value', 'label, prefix, suffix, decimals, from, progress (0-1 ring)'],
    'split'       => ['title', 'text, image or video, side (left|right — where the media goes; portrait: media on top)'],
    'cta'         => ['title', 'subtitle, button'],
    'credits'     => ['lines', 'title (rolls up over the scene)'],
    'caption'     => ['text', '(a subtitle-like line at the bottom)'],
  ];

  /** `place` keywords: a 3×3 position inside the safe area (mirror PLACES in orphic.js). */
  public const PLACES = ['top-left', 'top', 'top-right', 'left', 'center', 'right', 'bottom-left', 'bottom', 'bottom-right'];

  /** Color grades for `grade` (mirrors GRADES in orphic.js). */
  public const GRADES = ['cinema', 'teal-orange', 'warm', 'cool', 'noir', 'vintage', 'bleach', 'dream', 'matrix'];

  /** Lens effects for `lens`, each 0–1 (aberration in px): bloom, aberration, flare, leak. */
  public const LENS = ['bloom', 'aberration', 'flare', 'leak'];

  /**
   * Video formats: pick one from the start (ask what the video is for) and design for that size.
   * `format` fills width/height when they are not given. Mirrored by FORMATS in orphic.js.
   */
  public const FORMATS = [
    'landscape'    => [1920, 1080, '16:9', 'YouTube, website, presentation, TV'],
    'landscape-4k' => [3840, 2160, '16:9', 'YouTube 4K, large screens'],
    'landscape-hd' => [1280, 720, '16:9', 'light web video, quick drafts'],
    'ultrawide'    => [2560, 1080, '21:9', 'cinematic banner, ultrawide screens'],
    'portrait'     => [1080, 1920, '9:16', 'Instagram Reels, TikTok, YouTube Shorts, Stories, WhatsApp status'],
    'instagram'    => [1080, 1350, '4:5', 'Instagram / Facebook feed post'],
    'square'       => [1080, 1080, '1:1', 'feed post, LinkedIn, X (Twitter), marketplace'],
    'pinterest'    => [1080, 1620, '2:3', 'Pinterest pin'],
  ];

  public const PARTICLE_MODES = ['float', 'snow', 'sparkle', 'bokeh', 'stars'];

  public const EASINGS = [
    'linear',
    'easeInSine', 'easeOutSine', 'easeInOutSine',
    'easeInQuad', 'easeOutQuad', 'easeInOutQuad',
    'easeInCubic', 'easeOutCubic', 'easeInOutCubic',
    'easeInQuart', 'easeOutQuart', 'easeInOutQuart',
    'easeInExpo', 'easeOutExpo', 'easeInOutExpo',
    'easeInCirc', 'easeOutCirc', 'easeInOutCirc',
    'easeInBack', 'easeOutBack', 'easeInOutBack',
    'easeInElastic', 'easeOutElastic', 'easeInOutElastic',
    'easeInBounce', 'easeOutBounce', 'easeInOutBounce',
    'spring',
  ];

  /** Properties an animation may drive. */
  public const ANIMATABLE = [
    'x', 'y', 'width', 'height', 'opacity', 'rotation', 'scale', 'scaleX', 'scaleY',
    'radius', 'blur', 'fill', 'stroke', 'strokeWidth', 'color', 'fontSize',
    'x2', 'y2', 'progress', 'letterSpacing', 'innerRadius', 'glow', 'clipSize',
  ];

  /**
   * Narrator defaults. Engines:
   *   edge     Microsoft neural voices made by the server with edge-tts (portable Python, Rune Liberation)
   *   browser  the browser text-to-speech, recorded from the shared tab on the Voice page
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
    $preset          = self::FORMATS[$c['format'] ?? ''] ?? null;
    $c['width']      = (int) ($c['width'] ?? $preset[0] ?? 1920);
    $c['height']     = (int) ($c['height'] ?? $preset[1] ?? 1080);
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
        if (isset($el['content']) && is_string($el['content'])) {
          $el['content'] = self::newlines($el['content']);
        }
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

    // timeline voices: spoken at `start` (seconds; from the start of `scene` when anchored to one)
    $voices = [];
    foreach (array_values(is_array($c['voices'] ?? null) ? $c['voices'] : []) as $k => $v) {
      $v = self::narration($v, $c['narrator']);
      if ($v === null) {
        continue;
      }
      $v['id']    = (string) ($v['id'] ?? 'voice-' . ($k + 1));
      $v['start'] = (float) ($v['start'] ?? 0);
      $voices[] = $v;
    }
    $c['voices'] = $voices;

    // sound effects on the timeline: like voices, a file instead of a text
    $sounds = [];
    foreach (array_values(is_array($c['sounds'] ?? null) ? $c['sounds'] : []) as $k => $s) {
      $s = is_array($s) ? $s : ['src' => (string) $s];
      $s['id']     = (string) ($s['id'] ?? 'sound-' . ($k + 1));
      $s['start']  = (float) ($s['start'] ?? 0);
      $s['volume'] = (float) ($s['volume'] ?? 1);
      $sounds[] = $s;
    }
    $c['sounds'] = $sounds;

    $c['duration'] = self::duration($c);
    return $c;
  }

  /** Where every scene starts on the timeline: [scene id => seconds]. */
  public static function sceneStarts(array $c): array
  {
    $starts = [];
    $at = 0.0;
    foreach ($c['scenes'] ?? [] as $scene) {
      $starts[(string) ($scene['id'] ?? '')] = $at;
      $at += (float) ($scene['duration'] ?? 0);
    }
    return $starts;
  }

  /** The time a timeline item (voice or sound) starts: its scene start + start, or start alone (mirror of timeAt() in orphic.js). */
  public static function timeAt(array $item, array $starts): float
  {
    $scene = (string) ($item['scene'] ?? '');
    return ($scene !== '' ? (float) ($starts[$scene] ?? 0) : 0.0) + (float) ($item['start'] ?? 0);
  }

  /** Sound effects as audio tracks (mirror of soundTracks() in orphic.js). */
  public static function soundTracks(array $c): array
  {
    $starts = self::sceneStarts($c);
    $tracks = [];
    foreach ($c['sounds'] ?? [] as $s) {
      if (empty($s['src'])) {
        continue;
      }
      $start = self::timeAt($s, $starts);
      $track = ['src' => $s['src'], 'start' => $start, 'volume' => (float) ($s['volume'] ?? 1), 'trim' => (float) ($s['trim'] ?? 0)];
      foreach (['fadeIn', 'fadeOut', 'duck'] as $key) {
        if (isset($s[$key]) && is_numeric($s[$key])) {
          $track[$key] = (float) $s[$key];
        }
      }
      if (!empty($s['loop'])) {
        $track['loop'] = true;
      }
      if (isset($s['duration']) && (float) $s['duration'] > 0) {
        $track['end'] = $start + (float) $s['duration'];
      }
      $tracks[] = $track;
    }
    return $tracks;
  }

  /**
   * Errors of a `gsap` list (element or scene, see src/vessel/gsap.js): steps with one of to / from / fromTo / set
   * (or a label alone), `at` a number or a GSAP position string; scene steps name a `target` element id.
   */
  private static function gsapErrors($steps, string $path, ?array $ids = null): array
  {
    if (is_array($steps) && self::isAssoc($steps)) {
      $steps = [$steps];
    }
    if (!is_array($steps)) {
      return ["$path.gsap must be a list of steps, e.g. [{\"to\": {\"x\": 400}, \"duration\": 1, \"ease\": \"power2.out\"}]"];
    }
    $errors = [];
    foreach ($steps as $k => $step) {
      $q = "$path.gsap[$k]";
      if (!is_array($step) || !self::isAssoc($step)) {
        $errors[] = "$q must be an object";
        continue;
      }
      $verbs = array_values(array_intersect(['to', 'from', 'fromTo', 'set'], array_keys($step)));
      if (!$verbs && empty($step['label'])) {
        $errors[] = "$q needs to, from, fromTo or set (or a label)";
      }
      foreach (['to', 'from', 'set'] as $verb) {
        if (isset($step[$verb]) && (!is_array($step[$verb]) || ($step[$verb] !== [] && !self::isAssoc($step[$verb])))) {
          $errors[] = "$q.$verb must be an object of properties, e.g. {\"x\": 400, \"opacity\": 1}";
        }
      }
      if (isset($step['fromTo']) && !(is_array($step['fromTo']) && count($step['fromTo']) === 2 && !self::isAssoc($step['fromTo']))) {
        $errors[] = "$q.fromTo must be [from, to], two objects of properties";
      }
      if (isset($step['at']) && !is_numeric($step['at']) && !is_string($step['at'])) {
        $errors[] = "$q.at must be seconds or a GSAP position (\"<\", \"+=0.3\", a label)";
      }
      if (isset($step['duration']) && (!is_numeric($step['duration']) || $step['duration'] < 0)) {
        $errors[] = "$q.duration must be a number of seconds ≥ 0";
      }
      if (isset($step['ease']) && !is_string($step['ease'])) {
        $errors[] = "$q.ease must be a name, e.g. \"power2.out\", \"back.out(1.7)\" or \"easeOutCubic\"";
      }
      if ($ids !== null && $verbs) {
        $targets = (array) ($step['target'] ?? []);
        if (!$targets) {
          $errors[] = "$q.target is required in a scene: the element id (or a list of ids) the step moves";
        }
        foreach ($targets as $t) {
          if (!in_array((string) $t, $ids, true)) {
            $errors[] = "$q.target \"$t\" is not an element id of this scene (give the element an \"id\")";
          }
        }
      }
    }
    return $errors;
  }

  /** Errors of the voice settings of a scene narration or a timeline voice. */
  private static function voiceErrors(array $n, string $path): array
  {
    $errors = [];
    if (!in_array($n['engine'], self::NARRATOR_ENGINES, true)) {
      $errors[] = "$path.engine must be one of: " . implode(', ', self::NARRATOR_ENGINES);
    }
    if (trim($n['text']) === '') {
      $errors[] = "$path.text is required";
    }
    if (($n['rate'] ?? 1) < 0.1 || ($n['rate'] ?? 1) > 10) {
      $errors[] = "$path.rate must be between 0.1 and 10";
    }
    if (($n['pitch'] ?? 1) < 0 || ($n['pitch'] ?? 1) > 2) {
      $errors[] = "$path.pitch must be between 0 and 2";
    }
    if (($n['volume'] ?? 1) < 0 || ($n['volume'] ?? 1) > 1) {
      $errors[] = "$path.volume must be between 0 and 1";
    }
    return $errors;
  }

  /** Errors of the place of a timeline item: a known scene, a start that is a number ≥ 0, a unique id. */
  private static function timelineErrors(array $item, string $path, array $starts, array &$ids): array
  {
    $errors = [];
    if (!is_numeric($item['start'] ?? 0) || (float) ($item['start'] ?? 0) < 0) {
      $errors[] = "$path.start must be a number of seconds ≥ 0";
    }
    if (isset($item['scene']) && $item['scene'] !== '' && !array_key_exists((string) $item['scene'], $starts)) {
      $errors[] = "$path.scene \"{$item['scene']}\" is not a scene id (leave it out to place it on the whole timeline)";
    }
    if (isset($ids[$item['id']])) {
      $errors[] = "$path.id \"{$item['id']}\" is used more than once";
    }
    $ids[$item['id']] = true;
    return $errors;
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
    $errors = array_merge($errors, self::lookErrors($c, 'composition'));
    foreach ($c['fonts'] ?? [] as $k => $font) {
      if (!is_string($font) && !(is_array($font) && (isset($font['google']) || isset($font['family'], $font['src'])))) {
        $errors[] = "fonts[$k] must be a Google Fonts name (\"Bebas Neue\"), {google: \"Inter:wght@400;800\"} or {family, src}";
      }
    }
    if (isset($c['format']) && !isset(self::FORMATS[$c['format']])) {
      $errors[] = 'format must be one of: ' . implode(', ', array_keys(self::FORMATS));
    }
    if (isset($c['theme'])) {
      $base = is_string($c['theme']) ? $c['theme'] : ($c['theme']['base'] ?? 'midnight');
      if (!in_array($base, self::THEMES, true)) {
        $errors[] = 'theme must be one of: ' . implode(', ', self::THEMES) . ' (or {"base": …, "colors": {…}, "fonts": {…}})';
      }
    }
    if (isset($c['styles']) && (!is_array($c['styles']) || ($c['styles'] !== [] && !self::isAssoc($c['styles'])))) {
      $errors[] = 'styles must be an object of named element styles, e.g. {"title": {"fontSize": 120}}';
    }

    $ids = [];
    foreach ($c['scenes'] ?? [] as $i => $scene) {
      $p = "scenes[$i]";
      $range("$p.duration", $scene['duration'] ?? null, 'duration');
      if (isset($ids[$scene['id']])) {
        $errors[] = "$p.id \"{$scene['id']}\" is used more than once";
      }
      $ids[$scene['id']] = true;

      $errors = array_merge($errors, self::lookErrors($scene, $p));
      if (isset($scene['template'])) {
        $tpl = self::TEMPLATES[$scene['template']] ?? null;
        if (!$tpl) {
          $errors[] = "$p.template must be one of: " . implode(', ', array_keys(self::TEMPLATES));
        } elseif (empty($scene[$tpl[0]])) {
          $errors[] = "$p.{$tpl[0]} is required for the \"{$scene['template']}\" template";
        } elseif (in_array($tpl[0], ['items', 'lines'], true) && !is_array($scene[$tpl[0]])) {
          $errors[] = "$p.{$tpl[0]} must be a list of strings";
        }
      }
      if (isset($scene['transition'])) {
        $t = $scene['transition'];
        if (!in_array($t['type'], self::TRANSITIONS, true)) {
          $errors[] = "$p.transition.type must be one of: " . implode(', ', self::TRANSITIONS);
        }
        if (isset($t['easing']) && !self::isEasing($t['easing'])) {
          $errors[] = "$p.transition.easing is not a known easing";
        }
        // the first scene has nothing to transition from: it enters over the composition background
        if ($t['duration'] < 0 || $t['duration'] > $scene['duration']) {
          $errors[] = "$p.transition.duration must be between 0 and the scene duration";
        }
      }

      if (isset($scene['gsap'])) {
        $errors = array_merge($errors, self::gsapErrors($scene['gsap'], $p, array_map(fn($el) => (string) ($el['id'] ?? ''), $scene['elements'] ?? [])));
      }
      foreach ($scene['elements'] ?? [] as $j => $el) {
        $q = "$p.elements[$j]";
        $el = self::styled($el, $c['styles'] ?? []);
        $type = $el['type'] ?? null;
        if (!in_array($type, self::ELEMENT_TYPES, true)) {
          $errors[] = "$q.type must be one of: " . implode(', ', self::ELEMENT_TYPES);
          continue;
        }
        if ($type === 'text' && !isset($el['content']) && !isset($el['counter'])) {
          $errors[] = "$q.content is required for a text element (or a counter)";
        }
        if ($type === 'path' && empty($el['d'])) {
          $errors[] = "$q.d (SVG path data) is required for a path element";
        }
        if ($type === 'particles' && isset($el['mode']) && !in_array($el['mode'], self::PARTICLE_MODES, true)) {
          $errors[] = "$q.mode must be one of: " . implode(', ', self::PARTICLE_MODES);
        }
        foreach ((array) ($el['style'] ?? []) as $name) {
          if (!isset($c['styles'][$name])) {
            $errors[] = "$q.style \"$name\" is not defined in styles";
          }
        }
        foreach (['in' => self::PRESETS, 'out' => self::PRESETS, 'loop' => self::LOOPS] as $kind => $names) {
          if (!isset($el[$kind]) || ($kind === 'loop' && is_bool($el[$kind]))) {
            continue; // loop: true/false on a video repeats the file
          }
          $fx = is_string($el[$kind]) ? ['preset' => $el[$kind]] : (array) $el[$kind];
          if (!in_array($fx['preset'] ?? null, $names, true)) {
            $errors[] = "$q.$kind must be one of: " . implode(', ', $names);
          }
          if (isset($fx['split']) && !in_array($fx['split'], self::SPLITS, true)) {
            $errors[] = "$q.$kind.split must be one of: " . implode(', ', self::SPLITS);
          }
          if (isset($fx['easing']) && !self::isEasing($fx['easing'])) {
            $errors[] = "$q.$kind.easing is not a known easing";
          }
        }
        if (isset($el['counter']) && (!is_array($el['counter']) || !is_numeric($el['counter']['to'] ?? null))) {
          $errors[] = "$q.counter must be an object with a numeric \"to\", e.g. {\"from\": 0, \"to\": 100}";
        }
        if (isset($el['place']) && !in_array($el['place'], self::PLACES, true)) {
          $errors[] = "$q.place must be one of: " . implode(', ', self::PLACES);
        }
        if (isset($el['cell']) && !(is_array($el['cell']) && $el['cell'] !== [] && (isset($el['cell']['col']) || isset($el['cell']['row'])
            || count(array_filter($el['cell'], 'is_numeric')) === count($el['cell'])))) {
          $errors[] = "$q.cell must be [colStart, colEnd, rowStart, rowEnd] on the 12×12 grid, e.g. [1, 12, 5, 6]";
        }
        if ($type === 'html') {
          if (!isset($el['html']) || !is_string($el['html']) || trim($el['html']) === '') {
            $errors[] = "$q.html is required for an html element (your markup, e.g. \"<div class='card'>Hello</div>\")";
          }
          foreach (['width', 'height'] as $side) {
            if (!isset($el[$side]) || (!is_numeric($el[$side]) && !preg_match('/^\d+(\.\d+)?%$/', (string) $el[$side]))) {
              $errors[] = "$q.$side is required for an html element (pixels, or a percent of the frame)";
            }
          }
          foreach (['css', 'js'] as $code) {
            if (isset($el[$code]) && !is_string($el[$code])) {
              $errors[] = "$q.$code must be a string";
            }
          }
          if (isset($el['js']) && preg_match('/\b(setTimeout|setInterval|requestAnimationFrame|Date\.now|new Date)\b/', (string) $el['js'])) {
            $errors[] = "$q.js uses a clock (setTimeout / setInterval / requestAnimationFrame / Date): animate with CSS or element.animate(), or orphic.onFrame(t => …)";
          }
        }
        if ($type === 'svg' && empty($el['src']) && empty($el['svg'])) {
          $errors[] = "$q needs src (an .svg file: URL or assets/… path) or svg (the markup itself)";
        }
        if ($type === 'svg' && isset($el['colors']) && (!is_array($el['colors']) || !self::isAssoc($el['colors']))) {
          $errors[] = "$q.colors must be an object: {\"<color in the file>\": \"<new color or \$token>\"}";
        }
        if ($type === 'three') {
          if (!isset($el['setup']) || !is_string($el['setup']) || trim($el['setup']) === '') {
            $errors[] = "$q.setup is required for a three element: JS that builds the scene and returns t => { … }";
          } elseif (preg_match('/\b(setTimeout|setInterval|requestAnimationFrame|Date\.now|new Date|performance\.now|Math\.random)\b/', $el['setup'])) {
            $errors[] = "$q.setup uses a clock or Math.random: move things from t only (return t => { … }) so every render is the same";
          }
        }
        if (isset($el['clip'])) {
          $shape = is_string($el['clip']) ? $el['clip'] : ($el['clip']['shape'] ?? null);
          if (!in_array($shape, self::CLIP_SHAPES, true)) {
            $errors[] = "$q.clip must be one of: " . implode(', ', self::CLIP_SHAPES) . ' (or {shape, …})';
          } elseif ($shape === 'path' && empty($el['clip']['d'])) {
            $errors[] = "$q.clip.d (SVG path data) is required for a path clip";
          } elseif ($shape === 'text' && trim((string) ($el['clip']['text'] ?? '')) === '') {
            $errors[] = "$q.clip.text is required for a text clip";
          }
        }
        if (in_array($type, ['image', 'video'], true) && empty($el['src'])) {
          $errors[] = "$q.src is required for an $type element (a URL, or a path under dist/, e.g. assets/media/clip.mp4)";
        }
        if ($type === 'video' && isset($el['speed']) && (!is_numeric($el['speed']) || $el['speed'] <= 0)) {
          $errors[] = "$q.speed must be a positive number (1 = normal, 0.5 = slow motion)";
        }
        if (isset($el['duration']) && (!is_numeric($el['duration']) || $el['duration'] <= 0)) {
          $errors[] = "$q.duration must be a positive number (seconds)";
        }
        if (isset($el['gsap'])) {
          $errors = array_merge($errors, self::gsapErrors($el['gsap'], $q));
        }
        foreach ($el['animation'] ?? [] as $k => $anim) {
          $r = "$q.animation[$k]";
          if (!is_array($anim)) {
            $errors[] = "$r must be an object";
            continue;
          }
          if (isset($anim['easing']) && !self::isEasing($anim['easing'])) {
            $errors[] = "$r.easing must be one of: " . implode(', ', self::EASINGS) . ', cubic-bezier(a, b, c, d) or steps(n)';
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
      $errors = array_merge($errors, self::voiceErrors($n, "scenes[$i].narration"));
    }

    foreach ($c['audio'] ?? [] as $k => $track) {
      if (empty($track['src'])) {
        $errors[] = "audio[$k].src is required";
      }
    }

    $starts = self::sceneStarts($c);
    $ids = [];
    foreach ($c['voices'] ?? [] as $k => $v) {
      $n = self::voiceOf($v, $c['narrator'] ?? self::NARRATOR) + $v;
      $errors = array_merge($errors, self::voiceErrors($n, "voices[$k]"), self::timelineErrors($v, "voices[$k]", $starts, $ids));
    }
    $ids = [];
    foreach ($c['sounds'] ?? [] as $k => $s) {
      if (empty($s['src'])) {
        $errors[] = "sounds[$k].src is required (a library file such as assets/sounds/click.mp3, or a URL)";
      }
      if (!is_numeric($s['volume'] ?? 1) || (float) ($s['volume'] ?? 1) < 0) {
        $errors[] = "sounds[$k].volume must be a number ≥ 0";
      }
      if (isset($s['duration']) && (!is_numeric($s['duration']) || $s['duration'] <= 0)) {
        $errors[] = "sounds[$k].duration must be a positive number (seconds)";
      }
      $errors = array_merge($errors, self::timelineErrors($s, "sounds[$k]", $starts, $ids));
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
    $n['text'] = self::newlines((string) ($n['text'] ?? ''));
    if (isset($n['src']) && ($n['hash'] ?? '') !== self::narrationHash(self::voiceOf($n, $narrator))) {
      unset($n['src'], $n['hash'], $n['length'], $n['lead']); // the text or the voice changed: generate it again
    }
    if (isset($n['src']) && self::voiceGone((string) $n['src'])) {
      unset($n['src'], $n['hash'], $n['length'], $n['lead']); // the file is not on this machine (copied example, deleted): make it again
    }
    return $n;
  }

  /** A local voice file (assets/narration/…) that does not exist under dist/. Links and data URLs count as present. */
  public static function voiceGone(string $src): bool
  {
    if ($src === '' || preg_match('#^(https?:|data:|blob:)#i', $src)) {
      return false;
    }
    return !is_file(Orphic::path('dist/' . ltrim(str_replace('\\', '/', $src), '/')));
  }

  /** Drop src / hash / length / lead of voices whose file is missing, so the Voice page and the agent see them as not made. */
  public static function withoutGoneVoices(array $c): array
  {
    foreach ($c['scenes'] ?? [] as $i => $scene) {
      $n = $scene['narration'] ?? null;
      if (is_array($n) && isset($n['src']) && self::voiceGone((string) $n['src'])) {
        unset($c['scenes'][$i]['narration']['src'], $c['scenes'][$i]['narration']['hash'], $c['scenes'][$i]['narration']['length'], $c['scenes'][$i]['narration']['lead']);
      }
    }
    foreach ($c['voices'] ?? [] as $k => $v) {
      if (is_array($v) && isset($v['src']) && self::voiceGone((string) $v['src'])) {
        unset($c['voices'][$k]['src'], $c['voices'][$k]['hash'], $c['voices'][$k]['length'], $c['voices'][$k]['lead']);
      }
    }
    return $c;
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

  /** Same recipe as Orphic.narrationHash() in the browser: sha256 of engine|text|voice|lang|rate|pitch, 16 hex. */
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
    $starts = self::sceneStarts($c);
    foreach ($c['voices'] ?? [] as $n) {
      if (!empty($n['src'])) {
        $v = self::voiceOf($n, $c['narrator'] ?? self::NARRATOR);
        $start = self::timeAt($n, $starts) - (float) ($n['lead'] ?? 0);
        $tracks[] = ['src' => $n['src'], 'start' => max(0, $start), 'trim' => max(0, -$start), 'volume' => $v['volume']];
      }
    }
    return $tracks;
  }

  /** grade / lens of a composition or a scene. */
  private static function lookErrors(array $o, string $path): array
  {
    $errors = [];
    if (isset($o['grade'])) {
      $preset = is_string($o['grade']) ? $o['grade'] : ($o['grade']['preset'] ?? null);
      if ($preset !== null && $preset !== 'none' && !in_array($preset, self::GRADES, true)) {
        $errors[] = "$path.grade must be one of: none, " . implode(', ', self::GRADES) . ' (or an object with preset, contrast, saturation, …)';
      }
    }
    if (isset($o['lens'])) {
      if (!is_array($o['lens'])) {
        $errors[] = "$path.lens must be an object, e.g. {\"leak\": 0.4, \"bloom\": 0.3}";
      } else {
        foreach ($o['lens'] as $key => $value) {
          if (!in_array($key, self::LENS, true)) {
            $errors[] = "$path.lens.$key is unknown (use: " . implode(', ', self::LENS) . ')';
          }
        }
      }
    }
    return $errors;
  }

  /** The sound of video elements with a volume (mirror of videoTracks() in orphic.js). */
  public static function videoTracks(array $c): array
  {
    $tracks = [];
    $at = 0.0;
    foreach ($c['scenes'] ?? [] as $scene) {
      foreach ($scene['elements'] ?? [] as $el) {
        if (($el['type'] ?? '') === 'video' && !empty($el['src']) && (float) ($el['volume'] ?? 0) > 0) {
          $start = $at + (float) ($el['start'] ?? 0);
          $end = $at + (isset($el['duration']) ? (float) ($el['start'] ?? 0) + (float) $el['duration'] : (float) $scene['duration']);
          $tracks[] = ['src' => $el['src'], 'start' => $start, 'trim' => (float) ($el['trim'] ?? 0), 'volume' => (float) $el['volume'], 'end' => $end];
        }
      }
      $at += (float) ($scene['duration'] ?? 0);
    }
    return $tracks;
  }

  /** When each generated voice is heard: [['from' => s, 'to' => s]] (mirror of narrationSpans() in orphic.js). */
  public static function narrationSpans(array $c): array
  {
    $spans = [];
    $at = 0.0;
    foreach ($c['scenes'] ?? [] as $scene) {
      $n = $scene['narration'] ?? null;
      if ($n && !empty($n['src']) && !empty($n['length'])) {
        $delay = self::voiceOf($n, $c['narrator'] ?? self::NARRATOR)['delay'];
        $spans[] = ['from' => $at + $delay, 'to' => $at + $delay + (float) $n['length']];
      }
      $at += (float) ($scene['duration'] ?? 0);
    }
    $starts = self::sceneStarts($c);
    foreach ($c['voices'] ?? [] as $n) {
      if (!empty($n['src']) && !empty($n['length'])) {
        $from = self::timeAt($n, $starts);
        $spans[] = ['from' => $from, 'to' => $from + (float) $n['length']];
      }
    }
    return $spans;
  }

  /** Things worth fixing that do not block saving (e.g. a voice longer than its scene). */
  public static function warnings(array $c): array
  {
    $warnings = [];
    $starts = self::sceneStarts($c);
    $total = self::duration($c);
    foreach ([['voices', 'Voice'], ['sounds', 'Sound']] as [$key, $label]) {
      foreach ($c[$key] ?? [] as $item) {
        $at = self::timeAt($item, $starts);
        $end = $at + (float) ($item['length'] ?? 0);
        if ($at >= $total) {
          $warnings[] = sprintf('%s "%s" starts at %.1fs, after the video ends (%.1fs) — it is not heard', $label, $item['id'], $at, $total);
        } elseif ($end > $total + 0.05) {
          $warnings[] = sprintf('%s "%s" runs until %.1fs, past the end of the video (%.1fs) — it is cut', $label, $item['id'], $end, $total);
        }
      }
    }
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
   * Served by the MCP tool `orphic_schema` and the resource `orphic://schema`.
   */
  public static function describe(): array
  {
    return [
      'schema' => self::SCHEMA,
      'summary' => 'A video is a list of scenes played one after another. Each scene holds elements drawn on a canvas. '
        . 'Style comes from a theme (palette + fonts, used with "$tokens"), motion presets (in / out / loop, text split into '
        . 'letters or words with a stagger), backgrounds (gradients, moving blobs, grids), a camera per scene, particles, '
        . 'overlays (grain, vignette) and transitions. Fine control: keyframe animations on any property. Times are in seconds; '
        . 'positions accept pixels (960) or percentages of the frame ("50%"). Elements are centred on (x, y).',
      'formats' => array_map(fn($f) => "{$f[0]}x{$f[1]} ({$f[2]}) — {$f[3]}", self::FORMATS),
      'before_you_start' => 'Ask the user what the video is for (where it will be posted) unless they already said, pick the matching '
        . '"format" and design every scene for that size from the start: positions and sizes do not adapt when the size changes later. '
        . 'Portrait (9:16): stack things vertically, max ~3 words per line (fontSize 90–120), keep 8 % margins top/bottom for app UI.',
      'style_guide' => [
        'Pick a theme and use its tokens ("$primary", "$accent", "$text", "$muted", "$surface", "$bg", "$primary/30" = 30 % alpha) instead of raw colors.',
        'Put repeated looks in "styles" and reference them with "style": "title".',
        'Give every element an entrance ("in"); headlines look best with {"preset": "mask-up", "split": "word"} or {"preset": "fade-up", "split": "letter"}.',
        'Stagger entrances with "delay" so the eye follows one thing at a time; leave 0.6–1 s of calm at the end of each scene.',
        'Use one moving background (blobs or a slow gradient spin) and a gentle camera zoom, e.g. {"zoom": [1, 1.06]}.',
        'Add depth with particles (bokeh / sparkle) and an overlay {"grain": 0.06, "vignette": 0.45}.',
        'Big type (90–160 px at 1080p), fontWeight 700+ uses the theme display font, at most ~8 words per scene.',
        'Sound makes the video: background music ("audio", ducked under voices), sound effects ("sounds") on transitions and entrances, '
          . 'and a voice-over when it helps. Add them without being asked; a link (direct audio URL or "openverse:<id>") is enough.',
        'Prefer scene templates (title, quote, list, stat, split, cta, lower-third, credits, caption) — they are laid out for every format — '
          . 'and "cell"/"place" over raw x/y for your own elements.',
        'Keep text inside the safe area (default margins: 6 % left/right and 8 % top/bottom, 7 % / 10 % in portrait): x between ~10 % and ~90 %. '
          . 'The engine wraps text at the safe width and pulls it back inside, but design for it: one idea per line, short lines.',
        'For a cinematic look: footage or photos (video / image elements, fit cover, a slow camera zoom), a "grade" (cinema, teal-orange, noir …), '
          . 'a little "lens" (leak 0.3, bloom 0.3), overlay letterbox 0.1 + grain 0.06, slow motion (speed 0.5), few words, serif or condensed fonts.',
      ],
      'composition' => [
        'id' => 'string slug (optional, derived from title)',
        'title' => 'string',
        'format' => implode('|', array_keys(self::FORMATS)) . ' — fills width/height (see formats)',
        'width' => 'int, default from format, else 1920 (even)',
        'height' => 'int, default from format, else 1080 (even)',
        'fps' => 'int 1-120, default 30',
        'theme' => implode('|', self::THEMES) . ' or {base, colors: {bg, surface, primary, accent, text, muted}, fonts: {display, body}}. '
          . 'Tokens: ' . implode(', ', array_map(fn($t) => '$' . $t, self::THEME_TOKENS)) . '. Theme fonts load from Google Fonts; '
          . 'text uses $body, or $display when fontWeight >= 700',
        'background' => 'CSS color or token, default #000000 (use "$bg" with a theme)',
        'styles' => 'named element styles: {"title": {"type": "text", "fontSize": 140, "fontWeight": 800}} — elements use "style": "title" (or a list)',
        'overlay' => '{grain: 0-1, vignette: 0-1, scanlines: 0-1, letterbox: 0-0.4 (bar height), tint: color} over every frame; a scene may override',
        'fonts' => 'Google Fonts by name, e.g. ["Bebas Neue", "Playfair Display"] (or {google: "Inter:wght@400;800"}, or {family, src} files). '
          . 'Any fontFamily used by a text is also loaded from Google Fonts automatically',
        'grid' => 'layout grid over the safe area: {columns: 12, rows: 12, gap: 0} (default); a scene may override. Elements use "cell" or "place"',
        'safe' => 'safe area (default on): {x: 0.06, y: 0.08} margins as fractions of the frame, or false. Text wraps at the safe width and is kept inside',
        'grade' => 'color grade over every frame: ' . implode('|', self::GRADES) . ' or {preset, amount 0-1, brightness, contrast, saturation, hue (deg), '
          . 'sepia, grayscale, temperature -1..1, tint -1..1, fade 0-0.5}; a scene may override ("none" to switch it off)',
        'lens' => 'lens effects: {bloom: 0-1, aberration: px, flare: 0-1 or {x, y, amount, color}, leak: 0-1}; a scene may override',
        'scenes' => 'list of scenes (required)',
        'audio' => 'list of {src, start, volume, fadeIn, fadeOut, trim, loop, duck}; src = a path under dist/, a direct audio URL (any site) or '
          . '"openverse:<id>" — links are downloaded into the music library on save. Background music: orphic_search_music + orphic_add_music, '
          . 'or {src: <link>, loop: true, volume: 0.35, duck: 0.35, fadeIn: 1.5, fadeOut: 2.5}',
        'narrator' => 'defaults for every voice (scene narrations and timeline voices): {engine: "edge" (Microsoft neural voices: "id-ID-GadisNeural", "id-ID-ArdiNeural", …) '
          . 'or "browser" (a browser voice, recorded by the user), lang: "id-ID", voice: "", rate: 1, pitch: 1, volume: 1, delay: 0.3 (scene narrations only)}',
        'voices' => 'voice-over on the timeline, free of scene borders: [{id, text, start (seconds), scene (optional: start counts from that scene, '
          . 'so the voice moves with it), engine, voice, lang, rate, pitch, volume}]. Same voices as scene "narration" (made with orphic_generate_narration); '
          . 'use either, or both. src/hash/length are written when the voice is made',
        'sounds' => 'sound effects on the timeline: [{id, src (assets/sounds/…, a direct audio URL or "openverse:<id>" — links are downloaded into '
          . 'the sound library on save; or use orphic_search_sounds / orphic_add_sound), start (seconds), '
          . 'scene (optional anchor, like voices), volume (default 1), trim (seconds into the file), duration (cut after), fadeIn, fadeOut, loop, duck}]',
      ],
      'scene' => [
        'id' => 'string',
        'duration' => 'seconds (required)',
        'background' => 'color | {gradient: [colors], angle, spin: deg/s} | {radial: [colors], at: ["50%","40%"]} | '
          . '{base: color, blobs: [colors], speed, size} (moving mesh gradient) | {image, fit}; add grid: {size, color, move: [dx, dy]} or dots: {size, radius, color}',
        'template' => 'a designed scene: ' . implode(' | ', array_map(fn($k, $v) => "$k ({$v[0]}*; {$v[1]})", array_keys(self::TEMPLATES), self::TEMPLATES))
          . '. Put the fields on the scene, e.g. {"template": "quote", "duration": 5, "text": "…", "author": "…"}; extra "elements" are drawn on top',
        'grid' => 'overrides composition.grid for this scene',
        'grade' => 'overrides composition.grade for this scene',
        'lens' => 'overrides composition.lens for this scene',
        'camera' => '{zoom: [1, 1.08], x: [0, -40], y, rotation, easing, shake: px} — moves the whole scene over its duration (Ken Burns)',
        'transition' => '{type: ' . implode('|', self::TRANSITIONS) . ', duration: seconds, easing} — how this scene enters',
        'overlay' => 'like composition.overlay, for this scene only',
        'elements' => 'list of elements, drawn in order (later = on top)',
        'narration' => 'voice-over text of this scene: "text" or {text, engine, voice, lang, rate, pitch, volume, delay}. Keep it short enough for the scene '
          . '(about 2.5 words per second). Engine "edge" voices are made with orphic_generate_narration; "browser" voices are recorded on the Voice page. '
          . 'For a voice that crosses scenes or starts at an exact time, use composition "voices" instead',
      ],
      'element' => [
        'type' => implode('|', self::ELEMENT_TYPES),
        'layout' => 'instead of x/y: "cell": [colStart, colEnd, rowStart, rowEnd] on the 12×12 grid of the safe area (text: aligned in the cell, '
          . 'maxWidth = cell width; shapes/media: cell size unless width/height are set) or "place": ' . implode('|', self::PLACES),
        'common' => 'id, style, x, y, cell, place, start, duration, opacity (0-1), rotation (deg), scale, scaleX, scaleY, blur (px), '
          . 'shadow {color, blur, x, y}, glow (px or {blur, color}), anchor ("center"|"top-left"), in, out, loop, animation',
        'paint' => 'fill / color / stroke take a color, a token, {gradient: [colors], angle} (a stop may carry a position: "$accent 15%") or {radial: [colors]}',
        'text' => 'content, color, fontSize, fontFamily, fontWeight, align (left|center|right), lineHeight, maxWidth (wraps), letterSpacing, '
          . 'transform (uppercase|lowercase), stroke, strokeWidth, fill: "none" (outline only), box {fill, padding, radius, stroke} (a pill/label behind), '
          . 'counter {from, to, duration, delay, decimals, prefix, suffix, separator, decimal, easing} (counts up instead of content)',
        'rect' => 'width, height, fill, stroke, strokeWidth, radius',
        'circle' => 'radius, fill, stroke, strokeWidth, progress (0-1 draws an arc: progress rings)',
        'polygon' => 'radius, sides (default 6), fill, stroke, strokeWidth',
        'star' => 'radius, points (default 5), innerRadius, fill, stroke, strokeWidth',
        'line' => 'x, y, x2, y2, stroke, strokeWidth, progress (0-1 draws the line partially)',
        'path' => 'd (SVG path data), width / height (scales the path to fit), fill, stroke, strokeWidth, progress (0-1 draws the stroke on)',
        'image' => 'src (URL or a path under dist/, e.g. assets/media/photo.jpg), width, height, fit (cover|contain|fill), radius',
        'video' => 'src (URL or path), width, height (default the frame), fit (cover|contain|fill), radius, trim (seconds into the file), '
          . 'speed (0.5 = slow motion), loop, volume (0 = muted, default; >0 mixes its sound). Frame-exact in the export',
        'html' => 'your own code, drawn frame-exact: html (markup, required), css, js, width + height (required: the box, px or %), fonts '
          . '(Google Fonts names used by the code), radius. Animate with CSS @keyframes / transitions (time 0 = the element start) or '
          . 'element.animate(), or compute from t in js: orphic.onFrame(t => …) — never setTimeout / setInterval / requestAnimationFrame / Date. '
          . 'Use it for what the built-in elements cannot draw: UI cards, charts, tables, code blocks, magazine layouts, CSS effects. '
          . 'in / out / loop / gsap still apply to the whole box. <img> sources are inlined; no ::before/::after content, no CSS background-image URLs',
        'svg' => 'vector art (illustration, icon, logo): src (.svg URL or assets/… path) or svg (the markup), width and/or height '
          . '(the other follows the art), color (replaces currentColor), colors {"#000000": "$text", …} (recolor), fill (one color: a silhouette), '
          . 'fit (contain|cover|fill). Sharp at any size; moves like any element',
        'three' => '3D with Three.js (r160, frame-exact): setup = JS run once with THREE, scene, camera (perspective at z 6), renderer, width, '
          . 'height, theme (colors); it must return t => { … } (t = seconds since the element start) that moves things from t only — '
          . 'no clocks, no Math.random. width/height (default the frame), fov, lights: false (else an ambient + a key light), background '
          . '(default transparent). Example setup: "const m = new THREE.Mesh(new THREE.IcosahedronGeometry(1.4, 1), new THREE.MeshStandardMaterial({color: theme.primary, flatShading: true})); scene.add(m); return t => { m.rotation.y = t * .6; };"',
        'clip' => 'see an image / video / html / svg / three / rect through a shape: "circle" | "ellipse" | "rounded" ({radius}) | '
          . '{shape: "polygon", sides} or {points: [[0..1, 0..1], …]} | {shape: "star", points, inner} | {shape: "path", d, viewBox: [w, h]} | '
          . '{shape: "text", text, fontSize, fontWeight, fontFamily, letterSpacing} (the media inside the letters). '
          . 'Animate "clipSize" (0 = closed, 1 = full) for iris / reveal effects, e.g. animation {clipSize: [0, 1], duration: 1}',
        'particles' => 'mode (' . implode('|', self::PARTICLE_MODES) . '), count, colors [..] or fill, size [min, max], speed, seed, blend, '
          . 'width / height (region around x, y; default the whole frame) — deterministic',
      ],
      'motion' => [
        'in' => '"preset" or {preset, duration, delay, easing, split: letter|word|line (text), stagger: seconds, amount: distance factor}. '
          . 'Delay counts from element.start',
        'out' => 'same presets played backwards, ending at the element end (start + duration, else the scene end)',
        'presets' => self::PRESETS,
        'loop' => '"preset" or {preset, duration, delay, easing, stagger}; starts when "in" ends. Presets: ' . implode(', ', self::LOOPS)
          . '. With split text and a stagger, "wave" makes a wave',
        'animation' => 'fine control: object or list { <property>: [from, ..., to], duration, delay, easing, spring, loop, yoyo }. '
          . 'More than two values = evenly spaced keyframes; colors interpolate. Properties: ' . implode(', ', self::ANIMATABLE),
        'easing' => array_merge(self::EASINGS, ['cubic-bezier(a, b, c, d)', 'steps(n)']),
        'spring' => '{stiffness: 100, damping: 12, mass: 1} when easing is "spring"',
        'gsap' => 'GSAP timelines (frame-exact: built paused, seeked per frame). On an element: "gsap": [steps], time 0 = element start. '
          . 'On a scene: "gsap": [steps with "target": element id or [ids]], time 0 = scene start — for choreography in one scene '
          . '(open a box, nudge it, close it, then the next). A step: {to | from | fromTo: [from, to] | set: {props}, duration, ease, at, repeat, '
          . 'yoyo, repeatDelay, stagger, target, label}. Steps follow each other; "at": seconds, "<" (with the previous), "+=0.3", or a label. '
          . 'Props: any element property (x, y, width, height, opacity, rotation, scale, radius, blur, progress, fontSize, fill, stroke, color, …), '
          . '"60%", "+=100", "$accent". Ease: GSAP names ("power3.out", "back.out(1.7)", "elastic.out(1, 0.4)", "expo.inOut", "steps(6)", "none") '
          . 'or Orphic easings. GSAP wins over "animation" for the same property',
      ],
      'example' => self::example(),
    ];
  }

  public static function example(): array
  {
    return [
      'id' => 'hello-orphic',
      'title' => 'Hello Orphic',
      'format' => 'landscape',
      'fps' => 30,
      'theme' => 'midnight',
      'background' => '$bg',
      'overlay' => ['grain' => 0.05, 'vignette' => 0.45],
      'styles' => [
        'title' => ['type' => 'text', 'fontSize' => 150, 'fontWeight' => 800, 'letterSpacing' => -2],
        'label' => ['type' => 'text', 'fontSize' => 34, 'fontWeight' => 600, 'color' => '$primary', 'letterSpacing' => 8, 'transform' => 'uppercase'],
      ],
      'scenes' => [
        [
          'id' => 'intro',
          'duration' => 4,
          'background' => ['base' => '$bg', 'blobs' => ['$primary/60', '$accent/50', '$surface']],
          'camera' => ['zoom' => [1, 1.06]],
          'elements' => [
            ['type' => 'particles', 'mode' => 'bokeh', 'colors' => ['$primary', '$accent'], 'count' => 14],
            ['style' => 'label', 'content' => 'Programmatic video', 'x' => '50%', 'y' => '36%', 'in' => ['preset' => 'fade-up', 'delay' => 0.2]],
            ['style' => 'title', 'content' => 'Hello, World!', 'x' => '50%', 'y' => '50%',
              'in' => ['preset' => 'mask-up', 'split' => 'word', 'delay' => 0.4], 'out' => 'fade'],
            ['type' => 'rect', 'x' => '50%', 'y' => '62%', 'width' => 220, 'height' => 8, 'radius' => 4,
              'fill' => ['gradient' => ['$primary', '$accent']], 'in' => ['preset' => 'stretch', 'delay' => 0.9]],
          ],
        ],
      ],
    ];
  }

  /** An element with its named styles merged under it (the element wins), like the engine does. */
  public static function styled(array $el, $styles): array
  {
    $merged = [];
    foreach ((array) ($el['style'] ?? []) as $name) {
      if (is_array($styles[$name] ?? null)) {
        $merged = array_merge($merged, $styles[$name]);
      }
    }
    $el = array_merge($merged, $el);
    if (isset($el['animation']) && self::isAssoc($el['animation'])) {
      $el['animation'] = [$el['animation']];
    }
    return $el;
  }

  /** A literal "\\n" (as some AI clients write it, escaped twice) becomes a real new line. */
  public static function newlines(string $text): string
  {
    return str_replace(['\\r\\n', '\\n', "\r\n"], "\n", $text);
  }

  /** A named easing, "cubic-bezier(a, b, c, d)" or "steps(n)". */
  public static function isEasing($value): bool
  {
    return is_string($value) && (in_array($value, self::EASINGS, true)
      || preg_match('/^cubic-bezier\(\s*-?[\d.]+\s*,\s*-?[\d.]+\s*,\s*-?[\d.]+\s*,\s*-?[\d.]+\s*\)$/', $value)
      || preg_match('/^steps\(\s*\d+\s*\)$/', $value));
  }

  private static function isAssoc($value): bool
  {
    return is_array($value) && $value !== [] && array_keys($value) !== range(0, count($value) - 1);
  }
}
