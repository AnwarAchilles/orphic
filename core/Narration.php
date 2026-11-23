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
   * Generate the neural voices (engine "edge") of a composition on the server.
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
        continue; // browser voices are recorded in the Studio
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

  /** One scene: Microsoft neural voice → MP3 in public/assets/narration/. */
  public static function synthesize(string $composition, string $scene, array $v): array
  {
    $voice = NeuralVoice::voiceFor($v['voice'], $v['lang']);
    $mp3 = NeuralVoice::synthesize($v['text'], $voice, (float) $v['rate'], (float) $v['pitch']);
    $saved = self::save($composition, $scene, Composition::narrationHash($v), 'data:audio/mpeg;base64,' . base64_encode($mp3));
    return $saved + ['length' => NeuralVoice::duration($mp3), 'voice' => $voice];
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
