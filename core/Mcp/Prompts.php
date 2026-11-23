<?php

namespace Cineva\Mcp;

/**
 * Prompts
 *
 * Ready-made instructions an MCP client can offer its user.
 */
class Prompts
{
  public static function definitions(): array
  {
    return [[
      'name' => 'cineva_storyboard',
      'title' => 'Storyboard a video',
      'description' => 'Plan and build a short Cineva video about a topic.',
      'arguments' => [
        ['name' => 'topic', 'description' => 'What the video is about', 'required' => true],
        ['name' => 'duration', 'description' => 'Target length in seconds (default 15)', 'required' => false],
        ['name' => 'format', 'description' => 'landscape (1920x1080), portrait (1080x1920) or square (1080x1080)', 'required' => false],
      ],
    ]];
  }

  public static function get(string $name, array $args): array
  {
    if ($name !== 'cineva_storyboard') {
      throw new RpcException(-32602, "Unknown prompt: $name");
    }
    $topic = trim((string) ($args['topic'] ?? ''));
    if ($topic === '') {
      throw new RpcException(-32602, 'Argument "topic" is required');
    }
    $duration = (int) ($args['duration'] ?? 15) ?: 15;
    $size = match ($args['format'] ?? 'landscape') {
      'portrait' => '1080x1920',
      'square'   => '1080x1080',
      default    => '1920x1080',
    };

    $text = <<<TXT
    Create a Cineva video about: {$topic}

    1. Call cineva_schema to learn the composition format.
    2. Write a storyboard of 3–6 scenes that together last about {$duration} seconds.
       Give each scene one clear message, a background and a transition.
    3. Build the composition at {$size}, 30 fps, and make it look designed: pick a theme and use its
       "\$tokens", put repeated looks in "styles", give every element an "in" preset (headlines:
       mask-up split by word), use a moving background (blobs or gradient spin), a gentle camera
       zoom, particles and an overlay with grain + vignette. Keep text large and inside the frame.
    4. Save it with cineva_create_composition and share the preview URL.
    5. Tell the user to open the link and press Render video in the Studio to export it.
    TXT;

    return [
      'description' => "Storyboard: $topic",
      'messages' => [['role' => 'user', 'content' => ['type' => 'text', 'text' => $text]]],
    ];
  }
}
