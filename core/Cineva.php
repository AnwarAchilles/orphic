<?php

namespace Cineva;

/**
 * Cineva
 *
 * Shared facts of the project: where it lives, its version and its settings.
 */
class Cineva
{
  public const VERSION = '0.1.0';

  public const NAME = 'cineva';

  public static function root(): string
  {
    return dirname(__DIR__);
  }

  public static function path(string $relative = ''): string
  {
    return self::root() . ($relative !== '' ? '/' . ltrim($relative, '/') : '');
  }

  /** Base URL of the Studio, used in links handed to MCP clients. */
  public static function url(): string
  {
    return rtrim(getenv('CINEVA_URL') ?: 'http://127.0.0.1:8000', '/');
  }

  public static function ffmpeg(): ?string
  {
    $bin = getenv('CINEVA_FFMPEG') ?: 'ffmpeg';
    if (is_file($bin)) {
      return $bin;
    }
    // a build kept by Rune Liberation (php cast ffmpeg --install) comes before the system PATH
    if (!getenv('CINEVA_FFMPEG') && ($kept = Liberation::find('ffmpeg', 'ffmpeg'))) {
      return $kept;
    }
    $lookup = PHP_OS_FAMILY === 'Windows' ? 'where ' : 'command -v ';
    $found = trim((string) @shell_exec($lookup . escapeshellarg($bin) . ' 2>' . (PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null')));
    $found = strtok($found, "\r\n") ?: '';
    return $found !== '' ? $found : null;
  }
}
