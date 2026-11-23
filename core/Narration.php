<?php

namespace Cineva;

/**
 * Narration
 *
 * Voice-over files generated in the browser (text-to-speech recorded in the Studio)
 * are kept in public/assets/narration/<composition>/<scene>-<hash>.<ext>, so the
 * player can play them and FFmpeg can mix them like any audio track.
 */
class Narration
{
  public static function root(): string
  {
    return Cineva::path('public/assets/narration');
  }

  /**
   * Make the neural voices (engine "edge") of a composition with edge-tts.
   * $only: scene indexes; $all: also scenes whose voice is up to date. Returns [composition, generated].
   */
  public static function generate(array $composition, ?array $only = null, bool $all = false, ?callable $progress = null): array
  {
    $c = Composition::normalize($composition);
    $done = [];
    foreach ($c['scenes'] as $i => &$scene) {
      $n = $scene['narration'] ?? null;
      if (!$n || trim($n['text']) === '' || ($only !== null && !in_array($i, $only, true))) {
        continue;
      }
      $v = Composition::voiceOf($n, $c['narrator']);
      if ($v['engine'] !== 'edge') {
        continue; // browser voices are recorded on the Narrator page
      }
      $hash = Composition::narrationHash($v);
      if (!$all && $only === null && !empty($n['src']) && ($n['hash'] ?? '') === $hash) {
        continue;
      }
      if ($progress) {
        $progress($scene['id'], count($done));
      }
      $saved = self::synthesize($c['id'], $scene['id'], $v);
      $scene['narration'] = array_merge($n, ['src' => $saved['src'], 'hash' => $hash, 'length' => $saved['length'], 'lead' => 0]);
      $done[] = ['scene' => $scene['id'], 'index' => $i] + $saved;
    }
    unset($scene);
    return [$c, $done];
  }

  /** One scene: edge-tts → MP3 in public/assets/narration/<composition>/. */
  public static function synthesize(string $composition, string $scene, array $v): array
  {
    $voice = EdgeTts::voiceFor($v['voice'], $v['lang']);
    $hash = Composition::narrationHash($v);
    $dir = self::root() . '/' . Composition::slug($composition);
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    $scene = Composition::slug($scene);
    $tmp = "$dir/.$scene-$hash.part.mp3";
    $length = EdgeTts::synthesize($v['text'], $voice, (float) $v['rate'], (float) $v['pitch'], $tmp);
    foreach (glob("$dir/$scene-*.*") ?: [] as $old) {
      unlink($old); // one voice file per scene
    }
    rename($tmp, "$dir/$scene-$hash.mp3");
    return ['src' => 'assets/narration/' . Composition::slug($composition) . "/$scene-$hash.mp3",
      'bytes' => filesize("$dir/$scene-$hash.mp3"), 'length' => $length, 'voice' => $voice];
  }

  /** Make a sample MP3 without keeping it. Returns the bytes. */
  public static function preview(array $v): string
  {
    $file = tempnam(sys_get_temp_dir(), 'cineva') . '.mp3';
    try {
      EdgeTts::synthesize($v['text'], EdgeTts::voiceFor($v['voice'], $v['lang']), (float) $v['rate'], (float) $v['pitch'], $file);
      return (string) file_get_contents($file);
    } finally {
      @unlink($file);
    }
  }

  /** Save one recorded narration. Returns its src (relative to public/). */
  public static function save(string $composition, string $scene, string $hash, string $audio): array
  {
    $composition = Composition::slug($composition);
    $scene = Composition::slug($scene);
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

    $dir = self::root() . '/' . $composition;
    if (!is_dir($dir)) {
      mkdir($dir, 0775, true);
    }
    foreach (glob("$dir/$scene-*.*") ?: [] as $old) {
      unlink($old); // one voice file per scene
    }
    $file = "$scene-$hash.$ext";
    file_put_contents("$dir/$file", $binary);
    return ['src' => "assets/narration/$composition/$file", 'bytes' => strlen($binary)];
  }
}
