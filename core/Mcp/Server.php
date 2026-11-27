<?php

namespace Orphic\Mcp;

use Orphic\Orphic;

/**
 * Server
 *
 * A transport-agnostic Model Context Protocol server (JSON-RPC 2.0).
 * It only turns one message into one answer; the transports carry the bytes:
 *
 *   stdio → `php cast mcp`          (Rune runite, one JSON message per line)
 *   HTTP  → `POST /api/mcp`         (ExuraPHP route, Streamable HTTP with JSON answers)
 */
class Server
{
  public const PROTOCOL_VERSIONS = ['2025-06-18', '2025-03-26', '2024-11-05'];

  /** @var callable|null */
  private static $logger = null;

  public static function logger(?callable $logger): void
  {
    self::$logger = $logger;
  }

  public static function log(string $message): void
  {
    if (self::$logger) {
      (self::$logger)($message);
    }
  }

  /**
   * Handle a raw JSON string. Returns the JSON answer, or null for notifications.
   */
  public static function handleJson(string $raw): ?string
  {
    $message = json_decode($raw, true);
    if (!is_array($message)) {
      return self::encode(self::error(null, -32700, 'Parse error'));
    }
    // batches (2025-03-26) are answered element by element
    if (array_is_list($message) && $message !== []) {
      $answers = array_values(array_filter(array_map([self::class, 'handle'], $message)));
      return $answers ? self::encode($answers) : null;
    }
    $answer = self::handle($message);
    return $answer === null ? null : self::encode($answer);
  }

  /**
   * Handle one decoded JSON-RPC message.
   */
  public static function handle(array $message): ?array
  {
    $id = $message['id'] ?? null;
    $method = $message['method'] ?? null;
    $params = $message['params'] ?? [];
    $isNotification = !array_key_exists('id', $message);

    if (($message['jsonrpc'] ?? null) !== '2.0' || !is_string($method)) {
      // a response from the client (e.g. to a ping) needs no answer
      if (isset($message['result']) || isset($message['error'])) {
        return null;
      }
      return self::error($id, -32600, 'Invalid Request');
    }

    self::log("← $method");

    try {
      $result = match ($method) {
        'initialize'                => self::initialize($params),
        'ping'                      => new \stdClass(),
        'tools/list'                => ['tools' => Tools::definitions()],
        'tools/call'                => Tools::call((string) ($params['name'] ?? ''), (array) ($params['arguments'] ?? [])),
        'resources/list'            => ['resources' => Resources::list()],
        'resources/templates/list'  => ['resourceTemplates' => Resources::templates()],
        'resources/read'            => Resources::read((string) ($params['uri'] ?? '')),
        'prompts/list'              => ['prompts' => Prompts::definitions()],
        'prompts/get'               => Prompts::get((string) ($params['name'] ?? ''), (array) ($params['arguments'] ?? [])),
        'logging/setLevel'          => new \stdClass(),
        'notifications/initialized',
        'notifications/cancelled',
        'notifications/roots/list_changed' => null,
        default => throw new RpcException(-32601, "Method not found: $method"),
      };
    } catch (RpcException $e) {
      return $isNotification ? null : self::error($id, $e->getCode(), $e->getMessage(), $e->data);
    } catch (\Throwable $e) {
      self::log('✕ ' . $e->getMessage());
      return $isNotification ? null : self::error($id, -32603, $e->getMessage());
    }

    if ($isNotification) {
      return null;
    }
    return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
  }

  private static function initialize(array $params): array
  {
    $asked = (string) ($params['protocolVersion'] ?? '');
    $version = in_array($asked, self::PROTOCOL_VERSIONS, true) ? $asked : self::PROTOCOL_VERSIONS[0];

    return [
      'protocolVersion' => $version,
      'capabilities' => [
        'tools'     => ['listChanged' => false],
        'resources' => ['listChanged' => false, 'subscribe' => false],
        'prompts'   => ['listChanged' => false],
        'logging'   => new \stdClass(),
      ],
      'serverInfo' => [
        'name'    => Orphic::NAME,
        'title'   => 'Orphic — An Agentic System for Video Creation',
        'version' => Orphic::VERSION,
      ],
      'instructions' => 'Orphic creates videos from JSON compositions. Before writing one, ask the user what the video is for '
        . '(YouTube, Reels/TikTok/Shorts, Instagram feed, presentation, …) unless they already said, and set "format" to match '
        . '(landscape, portrait, instagram, square, …): a composition is designed for one size from the start. '
        . 'When the user has a story on the Story page, it is a script, not a composition: read it (orphic_list_stories, orphic_get_story) as the brief — intent, voice gender, notes, assets — '
        . 'then write the composition yourself and link it back (orphic_save_story with composition). '
        . 'Before you write a composition, read the cookbook: orphic_recipes lists step-by-step working recipes (01 basics → 10 a full video: '
        . 'text motion, layout & templates, voice & sound, GSAP choreography, media & clip, custom HTML, SVG, 3D); open the closest one '
        . '(orphic_recipes with its id) and follow its steps and patterns. Mix techniques from several recipes so videos do not all look alike. '
        . 'Call orphic_schema for the full format, then orphic_create_composition to save one. Preview it in the Studio at the '
        . 'returned URL; the user exports it there with the Render video button (MP4, WebM, MOV, GIF or PNG frames). '
        . 'Media: fetch it yourself by URL first. Every src (image, video, audio, sound) may simply be a direct link to a file you found '
        . '(a CDN, Pexels/Pixabay/Wikimedia file URLs, NCS, the user\'s server…): images and videos are cached on first use, audio links '
        . 'are downloaded into the Music / Sound library on save. "openverse:<id>" also works. Use the local libraries (assets/media, '
        . 'assets/music, assets/sounds — listed by orphic_search_music / orphic_search_sounds, uploaded by the user on the Assets / Music / '
        . 'Sound pages; see them with orphic_list_assets) only when the user put something there for you, or when you cannot get a file by URL. '
        . 'Made a file yourself (a generated image, a chart PNG, a WAV)? Upload it with orphic_add_asset (base64 "data" + "name", or a "url") '
        . 'and use the src it returns. '
        . 'Finish every video with sound, without being asked: background music in "audio", sound effects in "sounds" at the moments that '
        . 'need them — whooshes on transitions, pops and clicks on entrances, a hit on the key line — and a voice-over when it helps: '
        . '"voices" on the timeline at exact times (free across scenes; preferred) or "narration" per scene, then orphic_generate_narration. '
        . 'Which media may be used is the user\'s responsibility, not Orphic\'s.',
    ];
  }

  public static function error($id, int $code, string $message, $data = null): array
  {
    $error = ['code' => $code, 'message' => $message];
    if ($data !== null) {
      $error['data'] = $data;
    }
    return ['jsonrpc' => '2.0', 'id' => $id, 'error' => $error];
  }

  public static function encode($value): string
  {
    return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
  }
}
