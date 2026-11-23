<?php

namespace Cineva\Mcp;

use Cineva\Composition;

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
        ['name' => 'purpose', 'description' => 'What the video is for / where it will be posted (e.g. Instagram Reels, YouTube, presentation)', 'required' => false],
        ['name' => 'format', 'description' => 'landscape, landscape-4k, landscape-hd, ultrawide, portrait (9:16), instagram (4:5), square or pinterest — chosen from the purpose when omitted', 'required' => false],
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
    $format = (string) ($args['format'] ?? '');
    $purpose = trim((string) ($args['purpose'] ?? ''));
    $formats = implode("\n", array_map(fn($k, $f) => "       - $k: {$f[0]}x{$f[1]} ({$f[2]}) — {$f[3]}", array_keys(Composition::FORMATS), Composition::FORMATS));
    $sizeStep = isset(Composition::FORMATS[$format])
      ? "The format is \"$format\" (" . Composition::FORMATS[$format][0] . 'x' . Composition::FORMATS[$format][1] . ').'
      : ($purpose !== ''
        ? "The video is for: $purpose. Pick the matching format from the list below."
        : "First ask the user what the video is for (where it will be posted) and wait for the answer, then pick the format.")
      . "\n$formats";

    $text = <<<TXT
    Create a Cineva video about: {$topic}

    1. {$sizeStep}
       Set "format" in the composition and design every scene for that size from the start.
    2. Call cineva_schema to learn the composition format.
    3. Write a storyboard of 3–6 scenes that together last about {$duration} seconds, with a title
       that fits the purpose. Give each scene one clear message, a background and a transition.
    4. Make it look designed: pick a theme and use its "\$tokens", put repeated looks in "styles",
       give every element an "in" preset (headlines: mask-up split by word), a moving background
       (blobs or gradient spin), a gentle camera zoom, particles and an overlay with grain + vignette.
       Keep text large and inside the frame (portrait: stack vertically, short lines).
    5. Save it with cineva_create_composition and share the preview URL.
    6. Tell the user to open the link and press Render video in the Studio to export it.
    TXT;

    return [
      'description' => "Storyboard: $topic",
      'messages' => [['role' => 'user', 'content' => ['type' => 'text', 'text' => $text]]],
    ];
  }
}
