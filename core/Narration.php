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
