<?php

namespace Cineva\Mcp;

use Cineva\Cineva;
use Cineva\Composition;
use Cineva\Render;
use Cineva\Store;

/**
 * Tools
 *
 * What an AI can do with Cineva through MCP. Every tool answers with a short text
 * summary plus `structuredContent`, so both chat clients and programs can read it.
 */
class Tools
{
  public static function definitions(): array
  {
    $compositionSchema = [
      'type' => 'object',
      'description' => 'A Cineva composition (see cineva_schema). Must contain "scenes".',
      'properties' => [
        'id' => ['type' => 'string'],
        'title' => ['type' => 'string'],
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

    return [
      self::tool('cineva_schema', 'Composition schema',
        'Describe the Cineva composition format (themes, styles, motion presets, elements, backgrounds, camera, overlays, animations) with a style guide and an example. Call this before writing a composition.',
        [], [], true),
      self::tool('cineva_list_compositions', 'List compositions',
        'List the saved compositions with their size, fps, duration and scene count.',
        [], [], true),
      self::tool('cineva_get_composition', 'Get composition',
        'Read one saved composition as JSON.',
        ['id' => $id], ['id'], true),
      self::tool('cineva_validate_composition', 'Validate composition',
        'Check a composition without saving it. Returns the normalized document and any errors.',
        ['composition' => $compositionSchema], ['composition'], true),
      self::tool('cineva_create_composition', 'Create or replace composition',
        'Save a composition (create, or replace when the id exists and overwrite is true). Returns its Studio preview URL.',
        ['composition' => $compositionSchema, 'overwrite' => ['type' => 'boolean', 'default' => false]], ['composition']),
      self::tool('cineva_add_scene', 'Add scene',
        'Append a scene to a saved composition, or insert it at a position.',
        ['id' => $id, 'scene' => ['type' => 'object', 'description' => 'A scene: {id, duration, background, transition, elements}'],
          'index' => ['type' => 'integer', 'description' => 'Insert position (0-based); omitted = append']],
        ['id', 'scene']),
      self::tool('cineva_delete_composition', 'Delete composition',
        'Delete a saved composition.',
        ['id' => $id], ['id'], false, true),
      self::tool('cineva_generate_narration', 'Generate narration voices',
        'Generate the voice-over files of a saved composition with Microsoft neural voices through edge-tts (scene narration with engine "edge", '
        . 'the default; Indonesian voice id-ID-GadisNeural). Write the narration text first; then the user can render the video in the Studio.',
        ['id' => $id, 'all' => ['type' => 'boolean', 'default' => false, 'description' => 'Also regenerate voices that are up to date']],
        ['id']),
      self::tool('cineva_list_renders', 'List renders',
        'List recent render jobs and their output files.',
        ['limit' => ['type' => 'integer', 'default' => 10]], [], true),
    ];
  }

  public static function call(string $name, array $args): array
  {
    return match ($name) {
      'cineva_schema' => self::ok('Cineva composition schema ' . Composition::SCHEMA, Composition::describe()),

      'cineva_list_compositions' => (function () {
        $list = Store::all();
        $text = $list
          ? implode("\n", array_map(fn($c) => "- {$c['id']} — {$c['title']} ({$c['width']}x{$c['height']} @{$c['fps']}fps, {$c['duration']}s, {$c['scenes']} scenes)", $list))
          : 'No compositions yet. Create one with cineva_create_composition.';
        return self::ok($text, ['compositions' => $list]);
      })(),

      'cineva_get_composition' => (function () use ($args) {
        $c = Store::get(self::need($args, 'id'));
        if (!$c) {
          return self::fail("Composition \"{$args['id']}\" not found.");
        }
        return self::ok(json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ['composition' => $c]);
      })(),

      'cineva_validate_composition' => (function () use ($args) {
        $c = Composition::normalize(self::composition($args));
        $errors = Composition::validate($c);
        return $errors
          ? self::fail("Invalid composition:\n- " . implode("\n- ", $errors), ['valid' => false, 'errors' => $errors])
          : self::ok("Valid: {$c['duration']}s, " . Composition::frames($c) . " frames at {$c['fps']}fps.", ['valid' => true, 'composition' => $c]);
      })(),

      'cineva_create_composition' => (function () use ($args) {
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

      'cineva_add_scene' => (function () use ($args) {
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

      'cineva_delete_composition' => Store::delete(self::need($args, 'id'))
        ? self::ok("Deleted \"{$args['id']}\".", ['deleted' => true])
        : self::fail("Composition \"{$args['id']}\" not found."),

      'cineva_generate_narration' => (function () use ($args) {
        $c = Store::get(self::need($args, 'id'));
        if (!$c) {
          return self::fail("Composition \"{$args['id']}\" not found.");
        }
        try {
          [$c, $done] = \Cineva\Narration::generate($c, null, !empty($args['all']));
        } catch (\Throwable $e) {
          return self::fail('Voice generation failed: ' . $e->getMessage());
        }
        [$c, $errors] = Store::save($c);
        if ($errors) {
          return self::fail("Voices were made but the composition is invalid:\n- " . implode("\n- ", $errors));
        }
        $errors = \Cineva\Composition::warnings($c);
        $lines = array_map(fn($d) => "- {$d['scene']}: {$d['length']}s ({$d['voice']})", $done);
        return self::ok(
          ($done ? 'Generated ' . count($done) . " voice(s):\n" . implode("\n", $lines) : 'All voices are up to date.')
            . ($errors ? "\nWarnings:\n- " . implode("\n- ", $errors) : '')
            . "\nRender it in the Studio: " . self::studio($c['id']),
          ['generated' => $done, 'warnings' => $errors, 'studio' => self::studio($c['id'])]
        );
      })(),

      'cineva_list_renders' => (function () use ($args) {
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
    return self::ok(
      "$verb \"{$c['id']}\" — {$c['width']}x{$c['height']} @{$c['fps']}fps, {$c['duration']}s, " . count($c['scenes']) . " scenes.\n"
        . "Preview and export: $url (press Render video in the Studio for MP4, WebM, MOV, GIF or PNG frames)",
      ['id' => $c['id'], 'duration' => $c['duration'], 'frames' => Composition::frames($c), 'studio' => $url]
    );
  }

  private static function studio(string $id): string
  {
    return Cineva::url() . '/?composition=' . rawurlencode($id);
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
