<?php

namespace Orphic;

/**
 * Narration
 *
 * Voice files, made by edge-tts on the server or recorded in the browser, are kept in
 *   dist/assets/narration/<composition>/<scene>-<hash>.<ext>          scene narrations
 *   dist/assets/narration/<composition>/voices/<voice>-<hash>.<ext>   timeline voices (composition.voices)
 * so the player can play them and FFmpeg can mix them like any audio track.
 */
class Narration
{
  public static function root(): string
  {
    return Orphic::path('dist/assets/narration');
  }

  /**
   * Make the neural voices (engine "edge") of a composition with edge-tts.
   * $only: scene indexes, $voices: timeline voice ids — when either is given, only those are made
   * (even when up to date); otherwise every voice that is missing or out of date.
   * $all: also voices that are up to date. Returns [composition, generated].
   */
  public static function generate(array $composition, ?array $only = null, bool $all = false, ?callable $progress = null, ?array $voices = null): array
  {
    $c = Composition::normalize($composition);
    $pick = $only !== null || $voices !== null;
    $done = [];

    foreach ($c['scenes'] as $i => &$scene) {
      $n = $scene['narration'] ?? null;
      if (!$n || trim($n['text']) === '' || ($pick && !in_array($i, $only ?? [], true))) {
        continue;
      }
      $made = self::make($c, $n, $scene['id'], '', $all || $pick, $progress, count($done));
      if ($made) {
        [$scene['narration'], $saved] = $made;
        $done[] = ['scene' => $scene['id'], 'index' => $i] + $saved;
      }
    }
    unset($scene);

    foreach ($c['voices'] as $k => &$voice) {
      if (trim($voice['text']) === '' || ($pick && !in_array($voice['id'], array_map('strval', $voices ?? []), true))) {
        continue;
      }
      $made = self::make($c, $voice, $voice['id'], 'voices', $all || $pick, $progress, count($done));
      if ($made) {
        [$voice, $saved] = $made;
        $done[] = ['voice' => $voice['id'], 'index' => $k] + $saved;
      }
    }
    unset($voice);

    return [$c, $done];
  }

  /** One voice (scene narration or timeline voice), unless it is browser-recorded or already up to date. */
  private static function make(array $c, array $n, string $name, string $folder, bool $force, ?callable $progress, int $count): ?array
  {
    $v = Composition::voiceOf($n, $c['narrator']);
    if ($v['engine'] !== 'edge') {
      return null; // browser voices are recorded on the Voice page
    }
    $hash = Composition::narrationHash($v);
    if (!$force && !empty($n['src']) && ($n['hash'] ?? '') === $hash) {
      return null;
    }
    if ($progress) {
      $progress($name, $count);
    }
    $saved = self::synthesize($c['id'], $name, $v, $folder);
    return [array_merge($n, ['src' => $saved['src'], 'hash' => $hash, 'length' => $saved['length'], 'lead' => 0]), $saved];
  }

  /** One voice: edge-tts → MP3 in dist/assets/narration/<composition>/[<folder>/]. */
  public static function synthesize(string $composition, string $name, array $v, string $folder = ''): array
  {
    $voice = EdgeTts::voiceFor($v['voice'], $v['lang']);
    $hash = Composition::narrationHash($v);
    [$dir, $public] = self::place($composition, $folder);
    $name = Composition::slug($name);
    $tmp = "$dir/.$name-$hash.part.mp3";
    $length = EdgeTts::synthesize($v['text'], $voice, (float) $v['rate'], (float) $v['pitch'], $tmp);
    self::clear($dir, $name);
    rename($tmp, "$dir/$name-$hash.mp3");
    return ['src' => "$public/$name-$hash.mp3", 'bytes' => filesize("$dir/$name-$hash.mp3"), 'length' => $length, 'voice' => $voice];
  }

  /** Make a sample MP3 without keeping it. Returns the bytes. */
  public static function preview(array $v): string
  {
    $file = tempnam(sys_get_temp_dir(), 'orphic') . '.mp3';
    try {
      EdgeTts::synthesize($v['text'], EdgeTts::voiceFor($v['voice'], $v['lang']), (float) $v['rate'], (float) $v['pitch'], $file);
      return (string) file_get_contents($file);
    } finally {
      @unlink($file);
    }
  }

  /**
   * Save one recorded voice: a scene narration, or a timeline voice when $voice is given.
   * Returns its src (relative to dist/).
   */
  public static function save(string $composition, string $scene, string $hash, string $audio, string $voice = ''): array
  {
    if (!preg_match('/^[a-f0-9]{16}$/', $hash)) {
      throw new \InvalidArgumentException('Invalid narration hash');
    }
    if (!preg_match('#^data:audio/(webm|ogg|wav|x-wav|mpeg|mp4)(;[^,]*)?;base64,#', $audio, $m)) {
      throw new \InvalidArgumentException('Narration must be a base64 audio data URL');
    }
    $binary = base64_decode(substr($audio, strlen($m[0])), true);
    if ($binary === false || strlen($binary) < 64) {
      throw new \InvalidArgumentException('Narration audio is empty');
    }
    $ext = match ($m[1]) {
      'ogg' => 'ogg',
      'wav', 'x-wav' => 'wav',
      'mpeg' => 'mp3',
      'mp4' => 'm4a',
      default => 'webm',
    };

    [$dir, $public] = self::place($composition, $voice !== '' ? 'voices' : '');
    $name = Composition::slug($voice !== '' ? $voice : $scene);
    self::clear($dir, $name);
    $file = "$name-$hash.$ext";
    file_put_contents("$dir/$file", $binary);
    return ['src' => "$public/$file", 'bytes' => strlen($binary)];
  }

  /** The folder of a composition's voices: [path on disk, path under dist/]. */
  private static function place(string $composition, string $folder): array
  {
    $public = 'assets/narration/' . Composition::slug($composition) . ($folder !== '' ? "/$folder" : '');
    $dir = Orphic::path('dist/' . $public);
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    return [$dir, $public];
  }

  /** One voice file per name: remove the older ones (only "<name>-<hash>.<ext>", never "<name>-2-…"). */
  private static function clear(string $dir, string $name): void
  {
    foreach (glob("$dir/$name-*.*") ?: [] as $old) {
      if (preg_match('/^' . preg_quote($name, '/') . '-[a-f0-9]{16}\.\w+$/', basename($old))) {
        unlink($old);
      }
    }
  }
}
