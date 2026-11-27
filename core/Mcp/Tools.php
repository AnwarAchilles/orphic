<?php

namespace Orphic\Mcp;

use Orphic\Orphic;
use Orphic\Composition;
use Orphic\Media;
use Orphic\Music;
use Orphic\Render;
use Orphic\Store;
use Orphic\Story;

/**
 * Tools
 *
 * What an AI can do with Orphic through MCP. Every tool answers with a short text
 * summary plus `structuredContent`, so both chat clients and programs can read it.
 */
class Tools
{
  public static function definitions(): array
  {
    $compositionSchema = [
      'type' => 'object',
      'description' => 'A Orphic composition (see orphic_schema). Must contain "scenes".',
      'properties' => [
        'id' => ['type' => 'string'],
        'title' => ['type' => 'string'],
        'format' => ['type' => 'string', 'enum' => array_keys(Composition::FORMATS), 'description' => 'Video size by purpose (sets width/height) — ask the user what the video is for'],
        'width' => ['type' => 'integer'],
        'height' => ['type' => 'integer'],
        'fps' => ['type' => 'integer'],
        'background' => ['type' => 'string'],
        'scenes' => ['type' => 'array', 'items' => ['type' => 'object']],
        'audio' => ['type' => 'array', 'items' => ['type' => 'object']],
      ],
      'required' => ['scenes'],
    ];
    $id = ['type' => 'string', 'description' => 'Composition id (slug)'];
    $storySchema = [
      'type' => 'object',
      'description' => 'A story = a script, not a composition: {id, title, format, voice ("male"|"female"|""), script, notes (for the AI), '
        . 'assets: [paths / URLs for the whole video], composition (optional: id of the video you made from it), '
        . 'scenes: [{id, title, duration, hook (an attention line for this scene), narration (what is said), visual (what is seen), assets: [image / video / audio paths or URLs]}]}',
      'properties' => [
        'id' => ['type' => 'string'], 'title' => ['type' => 'string'], 'format' => ['type' => 'string', 'enum' => array_keys(Composition::FORMATS)],
        'voice' => ['type' => 'string', 'enum' => Story::VOICES], 'script' => ['type' => 'string'], 'notes' => ['type' => 'string'],
        'assets' => ['type' => 'array', 'items' => ['type' => 'string']], 'composition' => ['type' => 'string'],
        'scenes' => ['type' => 'array', 'items' => ['type' => 'object']],
      ],
      'required' => ['title'],
    ];


    return [
      self::tool('orphic_recipes', 'Recipes (start here)',
        'The cookbook: working compositions that each teach one technique, step by step — 01 basics, 02 text motion, 03 layout & templates, '
        . '04 voice & sound, 05 GSAP choreography, 06 media & clip, 07 custom HTML, 08 SVG & clip, 09 3D, 10 a full video. '
        . 'Without arguments: the list with every recipe\'s steps. With id: that recipe\'s whole composition to copy from. '
        . 'With topic (e.g. "voice", "3d", "clip", "chart"): the matching recipes. Read one before writing a composition.',
        ['id' => ['type' => 'string', 'description' => 'A recipe id, e.g. recipe-01-basics'],
          'topic' => ['type' => 'string', 'description' => 'What you want to make or learn, in a few words']],
        [], true),
      self::tool('orphic_schema', 'Composition schema',
        'Describe the Orphic composition format (themes, styles, motion presets, elements, backgrounds, camera, overlays, animations) with a style guide and an example. Call this before writing a composition.',
        [], [], true),
      self::tool('orphic_list_stories', 'List stories',
        'List the stories (scripts: what the writer wants the video to say and show) on the Story page.',
        [], [], true),
      self::tool('orphic_get_story', 'Get story',
        'Read one story — a script, not a composition. It tells you the intent: format, voice gender, the script, notes for you, '
        . 'assets for the whole video and per scene (title, duration, narration, visual, assets). Nothing is built from it automatically: '
        . 'read it, pick a recipe (orphic_recipes), then write the composition yourself — narration from the scenes, a real voice of the asked gender, '
        . 'the assets where the writer put them (scene assets in that scene, story assets anywhere fitting: music, logo, b-roll). '
        . 'Save it with orphic_create_composition, then set the story\'s composition to its id (orphic_save_story).',
        ['id' => ['type' => 'string', 'description' => 'Story id']], ['id'], true),
      self::tool('orphic_save_story', 'Save story',
        'Create or update a story (a script). Use it to split the user\'s script into scenes (title, duration, narration, visual, assets) '
        . 'or to link the composition you made from it. Keep the user\'s own script, notes and assets.',
        ['story' => $storySchema], ['story']),
      self::tool('orphic_list_compositions', 'List compositions',
        'List the saved compositions with their size, fps, duration and scene count.',
        [], [], true),
      self::tool('orphic_get_composition', 'Get composition',
        'Read one saved composition as JSON.',
        ['id' => $id], ['id'], true),
      self::tool('orphic_validate_composition', 'Validate composition',
        'Check a composition without saving it. Returns the normalized document and any errors.',
        ['composition' => $compositionSchema], ['composition'], true),
      self::tool('orphic_create_composition', 'Create or replace composition',
        'Save a composition (create, or replace when the id exists and overwrite is true). Set "format" from what the video is for (ask the user first if unknown). Returns its Studio preview URL.',
        ['composition' => $compositionSchema, 'overwrite' => ['type' => 'boolean', 'default' => false]], ['composition']),
      self::tool('orphic_add_scene', 'Add scene',
        'Append a scene to a saved composition, or insert it at a position.',
        ['id' => $id, 'scene' => ['type' => 'object', 'description' => 'A scene: {id, duration, background, transition, elements}'],
          'index' => ['type' => 'integer', 'description' => 'Insert position (0-based); omitted = append']],
        ['id', 'scene']),
      self::tool('orphic_delete_composition', 'Delete composition',
        'Delete a saved composition.',
        ['id' => $id], ['id'], false, true),
      self::tool('orphic_generate_narration', 'Generate narration voices',
        'Generate the voice-over files of a saved composition with Microsoft neural voices through edge-tts — scene narrations and timeline '
        . '"voices" with engine "edge" (the default; Indonesian voice id-ID-GadisNeural). Write the text first; then the user can render the video in the Studio.',
        ['id' => $id, 'all' => ['type' => 'boolean', 'default' => false, 'description' => 'Also regenerate voices that are up to date']],
        ['id']),
      self::tool('orphic_search_music', 'Search free music',
        'Fallback when you have no direct link: search free background music on Openverse (CC0, Public Domain or CC BY). Prefer putting a direct audio URL in "audio" yourself. Query with a mood or genre in English, '
        . 'e.g. "calm piano", "upbeat corporate", "lofi", "cinematic". Also lists the local music library (incl. files the user uploaded for you).',
        ['query' => ['type' => 'string'], 'page' => ['type' => 'integer', 'default' => 1],
          'length' => ['type' => 'string', 'enum' => ['short', 'medium', 'long'], 'description' => 'short < 30 s, medium, long > 10 min']],
        [], true),
      self::tool('orphic_add_music', 'Add background music',
        'Download a track (Openverse id from orphic_search_music, or a library file name) and set it as the background music of a saved '
        . 'composition: looped, faded, quiet (volume 0.35) and ducked under the narration (duck 0.35). Replaces the previous music.',
        ['id' => $id, 'track' => ['type' => 'string', 'description' => 'Openverse audio id, or a file in the music library'],
          'volume' => ['type' => 'number', 'default' => 0.35], 'duck' => ['type' => 'number', 'default' => 0.35, 'description' => 'Volume factor while a voice speaks (1 = no ducking)'],
          'fadeIn' => ['type' => 'number', 'default' => 1.5], 'fadeOut' => ['type' => 'number', 'default' => 2.5], 'loop' => ['type' => 'boolean', 'default' => true]],
        ['id', 'track']),
      self::tool('orphic_search_sounds', 'Search free sound effects',
        'Fallback when you have no direct link: search free sound effects on Openverse (CC0, Public Domain or CC BY): whoosh, click, pop, swoosh, ding, impact, typing, applause… '
        . 'Query in English. Also lists the local sound library (dist/assets/sounds, incl. uploads by the user). A direct URL in "sounds" works without this.',
        ['query' => ['type' => 'string'], 'page' => ['type' => 'integer', 'default' => 1],
          'length' => ['type' => 'string', 'enum' => ['short', 'medium', 'long'], 'description' => 'short < 30 s (most effects)']],
        [], true),
      self::tool('orphic_add_sound', 'Add a sound effect',
        'Download a sound effect (Openverse id from orphic_search_sounds, or a library file name) and place it on the timeline of a saved '
        . 'composition (composition.sounds). With "scene", start counts from that scene and the sound moves with it.',
        ['id' => $id, 'sound' => ['type' => 'string', 'description' => 'Openverse audio id, or a file in the sound library'],
          'start' => ['type' => 'number', 'default' => 0, 'description' => 'Seconds (from the scene start when scene is given)'],
          'scene' => ['type' => 'string', 'description' => 'Scene id to anchor to (optional)'],
          'volume' => ['type' => 'number', 'default' => 1], 'trim' => ['type' => 'number', 'description' => 'Seconds skipped at the start of the file'],
          'duration' => ['type' => 'number', 'description' => 'Cut the sound after this many seconds'],
          'fadeIn' => ['type' => 'number'], 'fadeOut' => ['type' => 'number']],
        ['id', 'sound']),
      self::tool('orphic_list_assets', 'List assets',
        'List the files already in Orphic: the user\'s uploads and cached links (assets/media, assets/media/remote), the music library '
        . '(assets/music) and the sound library (assets/sounds) — each with the src to put in a composition. Check it when the user says '
        . 'they prepared files, or before uploading something that may already be there.',
        ['kind' => ['type' => 'string', 'enum' => ['image', 'video', 'audio'], 'description' => 'Only this kind']], [], true),
      self::tool('orphic_add_asset', 'Add an asset',
        'Put a file into Orphic and get its src. Either "url" (a direct file link, downloaded now — so a broken link shows at once) or '
        . '"data" (base64, max 10 MB) with "name" (e.g. "chart.png") for a file you made yourself (an image you generated, a WAV…). '
        . '"to": media (images, videos, audio — default) | music | sound (the audio libraries). SVG markup needs no upload: use the '
        . 'svg element with inline "svg".',
        ['url' => ['type' => 'string', 'description' => 'Direct link to the file'],
          'data' => ['type' => 'string', 'description' => 'The file as base64 (no data: prefix needed)'],
          'name' => ['type' => 'string', 'description' => 'File name with extension, for data'],
          'to' => ['type' => 'string', 'enum' => ['media', 'music', 'sound'], 'default' => 'media']], []),
      self::tool('orphic_list_renders', 'List renders',
        'List recent render jobs and their output files.',
        ['limit' => ['type' => 'integer', 'default' => 10]], [], true),
    ];
  }

  public static function call(string $name, array $args): array
  {
    return match ($name) {
      'orphic_recipes' => (function () use ($args) {
        if (!empty($args['id'])) {
          $r = \Orphic\Recipes::get((string) $args['id']);
          if (!$r) {
            return self::fail("Recipe \"{$args['id']}\" not found. Call orphic_recipes without arguments for the list.");
          }
          $steps = implode("\n", (array) ($r['recipe']['steps'] ?? []));
          return self::ok("{$r['title']}\nTeaches: {$r['recipe']['teaches']}\n\nSteps:\n$steps\n\nThe whole working composition:\n"
            . json_encode($r, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ['recipe' => $r]);
        }
        $list = !empty($args['topic']) ? \Orphic\Recipes::find((string) $args['topic']) : \Orphic\Recipes::all();
        if (!$list) {
          return self::ok('No recipe matches — here is the whole cookbook.' . "\n" . implode("\n", array_map(fn($r) => "- {$r['id']}: {$r['teaches']}", \Orphic\Recipes::all())));
        }
        $text = implode("\n\n", array_map(fn($r) => "## {$r['id']} — {$r['title']}\nTeaches: {$r['teaches']}\nUse when: {$r['use_when']}\n"
          . implode("\n", $r['steps']), $list));
        return self::ok($text . "\n\nOpen one with orphic_recipes {\"id\": \"…\"} for its whole composition.", ['recipes' => $list]);
      })(),

      'orphic_schema' => self::ok('Orphic composition schema ' . Composition::SCHEMA, Composition::describe()),

      'orphic_list_stories' => (function () {
        $list = Story::all();
        $text = $list ? implode("\n", array_map(fn($x) => "- {$x['id']} — {$x['title']} ({$x['format']}, {$x['scenes']} scenes, ~{$x['duration']}s" . ($x['voice'] ? ", {$x['voice']} voice" : '')
          . ($x['composition'] ? ", composition {$x['composition']}" : '') . ')', $list)) : 'No stories yet.';
        return self::ok($text, ['stories' => $list]);
      })(),

      'orphic_get_story' => (function () use ($args) {
        $story = Story::get(self::need($args, 'id'));
        return $story ? self::ok(json_encode($story, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ['story' => $story])
          : self::fail("Story \"{$args['id']}\" not found.");
      })(),

      'orphic_save_story' => (function () use ($args) {
        if (!is_array($args['story'] ?? null)) {
          throw new RpcException(-32602, 'Argument "story" must be an object');
        }
        [$story, $errors] = Story::save($args['story']);
        return $errors ? self::fail("Not saved:\n- " . implode("\n- ", $errors), ['errors' => $errors])
          : self::ok("Story \"{$story['id']}\" saved: " . count($story['scenes']) . ' scenes, ~' . Story::duration($story) . "s.\nStory page: " . Orphic::url() . '/story', ['story' => $story]);
      })(),

      'orphic_list_compositions' => (function () {
        $list = Store::all();
        $text = $list
          ? implode("\n", array_map(fn($c) => "- {$c['id']} — {$c['title']} ({$c['width']}x{$c['height']} @{$c['fps']}fps, {$c['duration']}s, {$c['scenes']} scenes)", $list))
          : 'No compositions yet. Create one with orphic_create_composition.';
        return self::ok($text, ['compositions' => $list]);
      })(),

      'orphic_get_composition' => (function () use ($args) {
        $c = Store::get(self::need($args, 'id'));
        if (!$c) {
          return self::fail("Composition \"{$args['id']}\" not found.");
        }
        return self::ok(json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ['composition' => $c]);
      })(),

      'orphic_validate_composition' => (function () use ($args) {
        $c = Composition::normalize(self::composition($args));
        $errors = Composition::validate($c);
        return $errors
          ? self::fail("Invalid composition:\n- " . implode("\n- ", $errors), ['valid' => false, 'errors' => $errors])
          : self::ok("Valid: {$c['duration']}s, " . Composition::frames($c) . " frames at {$c['fps']}fps.", ['valid' => true, 'composition' => $c]);
      })(),

      'orphic_create_composition' => (function () use ($args) {
        $input = Composition::normalize(self::composition($args));
        if (Store::has($input['id']) && empty($args['overwrite'])) {
          return self::fail("Composition \"{$input['id']}\" already exists. Pass overwrite: true to replace it, or use another id.");
        }
        [$c, $errors] = Store::save($input);
        if ($errors) {
          return self::fail("Not saved — invalid composition:\n- " . implode("\n- ", $errors), ['errors' => $errors]);
        }
        return self::saved($c, 'Saved');
      })(),

      'orphic_add_scene' => (function () use ($args) {
        $c = Store::get(self::need($args, 'id'));
        if (!$c) {
          return self::fail("Composition \"{$args['id']}\" not found.");
        }
        $scene = $args['scene'] ?? null;
        if (!is_array($scene)) {
          throw new RpcException(-32602, 'Argument "scene" must be an object');
        }
        $index = isset($args['index']) ? max(0, min((int) $args['index'], count($c['scenes']))) : count($c['scenes']);
        array_splice($c['scenes'], $index, 0, [$scene]);
        [$c, $errors] = Store::save($c);
        if ($errors) {
          return self::fail("Scene not added:\n- " . implode("\n- ", $errors), ['errors' => $errors]);
        }
        return self::saved($c, "Scene added at position $index to");
      })(),

      'orphic_delete_composition' => Store::delete(self::need($args, 'id'))
        ? self::ok("Deleted \"{$args['id']}\".", ['deleted' => true])
        : self::fail("Composition \"{$args['id']}\" not found."),

      'orphic_generate_narration' => (function () use ($args) {
        $c = Store::get(self::need($args, 'id'));
        if (!$c) {
          return self::fail("Composition \"{$args['id']}\" not found.");
        }
        try {
          [$c, $done] = \Orphic\Narration::generate($c, null, !empty($args['all']));
        } catch (\Throwable $e) {
          return self::fail('Voice generation failed: ' . $e->getMessage());
        }
        [$c, $errors] = Store::save($c);
        if ($errors) {
          return self::fail("Voices were made but the composition is invalid:\n- " . implode("\n- ", $errors));
        }
        $errors = \Orphic\Composition::warnings($c);
        $lines = array_map(fn($d) => '- ' . (isset($d['scene']) ? "scene {$d['scene']}" : "voice {$d['voice']}") . ": {$d['length']}s", $done);
        return self::ok(
          ($done ? 'Generated ' . count($done) . " voice(s):\n" . implode("\n", $lines) : 'All voices are up to date.')
            . ($errors ? "\nWarnings:\n- " . implode("\n- ", $errors) : '')
            . "\nRender it in the Studio: " . self::studio($c['id']),
          ['generated' => $done, 'warnings' => $errors, 'studio' => self::studio($c['id'])]
        );
      })(),

      'orphic_search_music' => (function () use ($args) {
        $library = Music::library();
        $found = isset($args['query']) || isset($args['length']) ? Music::search((string) ($args['query'] ?? ''), (int) ($args['page'] ?? 1), $args['length'] ?? null) : null;
        $lines = [];
        if ($found) {
          $lines[] = "Openverse — \"{$found['query']}\", page {$found['page']}/{$found['pages']}:";
          foreach ($found['results'] as $r) {
            $lines[] = "- {$r['id']} · {$r['title']} — {$r['creator']} · {$r['duration']}s · {$r['license']}" . ($r['genres'] ? ' · ' . implode(', ', $r['genres']) : '');
          }
        }
        $lines[] = $library ? 'Library: ' . implode(', ', array_column($library, 'file')) : 'Library: empty';
        return self::ok(implode("\n", $lines), ['results' => $found['results'] ?? [], 'library' => $library]);
      })(),

      'orphic_add_music' => (function () use ($args) {
        $id = self::need($args, 'id');
        $track = self::need($args, 'track');
        $file = preg_match('/^[0-9a-f-]{36}$/i', $track) ? Music::download($track)['file'] : $track;
        $done = Music::use($id, $file, $args);
        $t = $done['track'];
        $credit = !empty($t['credit']) ? "\nCredit required (CC BY) — put it in the video description or an end card:\n{$t['credit']}" : '';
        return self::ok("Music set on \"$id\": {$t['title']} — {$t['creator']} ({$t['license']}), volume {$t['volume']}, duck {$t['duck']}.$credit\nStudio: " . self::studio($id),
          ['track' => $t, 'studio' => self::studio($id)]);
      })(),

      'orphic_search_sounds' => (function () use ($args) {
        $library = Music::library('sound');
        $found = isset($args['query']) || isset($args['length']) ? Music::search((string) ($args['query'] ?? ''), (int) ($args['page'] ?? 1), $args['length'] ?? null, 'sound') : null;
        $lines = [];
        if ($found) {
          $lines[] = "Openverse sound effects — \"{$found['query']}\", page {$found['page']}/{$found['pages']}:";
          foreach ($found['results'] as $r) {
            $lines[] = "- {$r['id']} · {$r['title']} — {$r['creator']} · {$r['duration']}s · {$r['license']}";
          }
        }
        $lines[] = $library ? 'Library: ' . implode(', ', array_column($library, 'file')) : 'Library: empty';
        return self::ok(implode("\n", $lines), ['results' => $found['results'] ?? [], 'library' => $library]);
      })(),

      'orphic_add_sound' => (function () use ($args) {
        $id = self::need($args, 'id');
        $sound = self::need($args, 'sound');
        $file = preg_match('/^[0-9a-f-]{36}$/i', $sound) ? Music::download($sound, 'sound')['file'] : $sound;
        $done = Music::sound($id, $file, $args);
        $s = $done['sound'];
        $at = (isset($s['scene']) ? "{$s['start']}s into scene {$s['scene']}" : "{$s['start']}s");
        $credit = !empty($s['credit']) ? "\nCredit required (CC BY) — put it in the video description or an end card:\n{$s['credit']}" : '';
        return self::ok("Sound \"{$s['id']}\" (" . ($s['title'] ?? $file) . ") placed on \"$id\" at $at.$credit\nStudio: " . self::studio($id),
          ['sound' => $s, 'studio' => self::studio($id)]);
      })(),

      'orphic_list_assets' => (function () use ($args) {
        $kind = (string) ($args['kind'] ?? '');
        $list = array_values(array_filter(Media::library(), fn($a) => $a['folder'] !== 'proxy'));
        foreach (['music', 'sound'] as $lib) {
          foreach (Music::library($lib) as $m) {
            $list[] = ['file' => $m['file'], 'src' => $m['src'], 'kind' => 'audio', 'bytes' => $m['bytes'] ?? null, 'folder' => $lib,
              'title' => $m['title'] ?? null, 'license' => $m['license'] ?? null, 'credit' => $m['credit'] ?? null];
          }
        }
        $list = array_values(array_filter($list, fn($a) => $kind === '' || $a['kind'] === $kind));
        $text = $list ? implode("\n", array_map(fn($a) => "- [{$a['folder']}] {$a['kind']} {$a['src']}" . (!empty($a['bytes']) ? ' (' . round($a['bytes'] / 1024) . ' KB)' : ''), $list))
          : 'No assets yet.';
        return self::ok($text, ['assets' => $list]);
      })(),

      'orphic_add_asset' => (function () use ($args) {
        $to = (string) ($args['to'] ?? 'media') ?: 'media';
        if (!in_array($to, ['media', 'music', 'sound'], true)) {
          throw new RpcException(-32602, '"to" must be media, music or sound');
        }
        try {
          if (!empty($args['url'])) {
            $entry = $to === 'media' ? Media::fetch((string) $args['url']) : Music::import((string) $args['url'], $to);
          } elseif (!empty($args['data'])) {
            $name = trim((string) ($args['name'] ?? ''));
            if ($name === '' || !str_contains($name, '.')) {
              throw new \InvalidArgumentException('"name" with an extension is needed with "data", e.g. "chart.png"');
            }
            $b64 = preg_replace('#^data:[^,]*,#', '', (string) $args['data']);
            $bytes = base64_decode(preg_replace('/\s+/', '', $b64), true);
            if ($bytes === false) {
              throw new \InvalidArgumentException('"data" is not valid base64');
            }
            if (strlen($bytes) > 10 * 1048576) {
              throw new \InvalidArgumentException('The file is larger than 10 MB — put it somewhere online and pass "url"');
            }
            $entry = $to === 'media' ? Media::upload($name, $bytes) : Music::upload($name, $bytes, $to);
          } else {
            throw new \InvalidArgumentException('Give "url" or "data" + "name"');
          }
        } catch (\Throwable $e) {
          return self::fail('Not added: ' . $e->getMessage());
        }
        if (!$entry) {
          return self::fail('Not added: give a direct http(s) link to the file');
        }
        return self::ok("Added: {$entry['src']}" . (isset($entry['kind']) ? " ({$entry['kind']})" : '') . ' — use it as "src" in the composition.', ['asset' => $entry]);
      })(),

      'orphic_list_renders' => (function () use ($args) {
        $jobs = Render::jobs((int) ($args['limit'] ?? 10));
        $text = $jobs
          ? implode("\n", array_map(fn($j) => "- {$j['job']} [{$j['status']}] {$j['format']}" . (isset($j['output']) ? " → {$j['output']}" : ''), $jobs))
          : 'No renders yet.';
        return self::ok($text, ['renders' => $jobs]);
      })(),

      default => throw new RpcException(-32602, "Unknown tool: $name"),
    };
  }

  private static function saved(array $c, string $verb): array
  {
    $url = self::studio($c['id']);
    $notes = \Orphic\Store::$notes;
    return self::ok(
      "$verb \"{$c['id']}\" — {$c['width']}x{$c['height']} @{$c['fps']}fps, {$c['duration']}s, " . count($c['scenes']) . " scenes, "
        . count($c['audio'] ?? []) . ' music track(s), ' . count($c['sounds'] ?? []) . ' sound(s), ' . count($c['voices'] ?? []) . " timeline voice(s).\n"
        . "Preview and export: $url (press Render video in the Studio for MP4, WebM, MOV, GIF or PNG frames)"
        . ($notes ? "\nLinks not imported (kept as written):\n- " . implode("\n- ", $notes) : '')
        . (empty($c['audio']) ? "\nNo music yet: orphic_search_music → orphic_add_music, or put a link in audio[].src." : '')
        . (empty($c['sounds']) ? "\nNo sound effects yet: orphic_search_sounds → orphic_add_sound, or put links in sounds[].src at the moments that need them." : ''),
      ['id' => $c['id'], 'duration' => $c['duration'], 'frames' => Composition::frames($c), 'studio' => $url, 'notes' => $notes]
    );
  }

  private static function studio(string $id): string
  {
    return Orphic::url() . '/studio?composition=' . rawurlencode($id);
  }

  private static function composition(array $args): array
  {
    $c = $args['composition'] ?? null;
    if (is_string($c)) {
      $c = json_decode($c, true); // some clients send the object as a JSON string
    }
    if (!is_array($c)) {
      throw new RpcException(-32602, 'Argument "composition" must be an object');
    }
    return $c;
  }

  private static function need(array $args, string $key): string
  {
    if (!isset($args[$key]) || !is_scalar($args[$key]) || $args[$key] === '') {
      throw new RpcException(-32602, "Argument \"$key\" is required");
    }
    return (string) $args[$key];
  }

  private static function tool(string $name, string $title, string $description, array $props, array $required,
    bool $readOnly = false, bool $destructive = false): array
  {
    $schema = ['type' => 'object', 'properties' => $props ?: new \stdClass()];
    if ($required) {
      $schema['required'] = $required;
    }
    return [
      'name' => $name,
      'title' => $title,
      'description' => $description,
      'inputSchema' => $schema,
      'annotations' => ['readOnlyHint' => $readOnly, 'destructiveHint' => $destructive],
    ];
  }

  private static function ok(string $text, array $data = []): array
  {
    return ['content' => [['type' => 'text', 'text' => $text]], 'structuredContent' => $data ?: new \stdClass(), 'isError' => false];
  }

  private static function fail(string $text, array $data = []): array
  {
    return ['content' => [['type' => 'text', 'text' => $text]], 'structuredContent' => $data ?: new \stdClass(), 'isError' => true];
  }
}
