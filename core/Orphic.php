<?php

namespace Orphic;

/**
 * Orphic
 *
 * Shared facts of the project: where it lives, its version and its settings.
 */
class Orphic
{
  public const VERSION = '1.0.0';

  public const NAME = 'orphic';

  public static function root(): string
  {
    return dirname(__DIR__);
  }

  public static function path(string $relative = ''): string
  {
    return self::root() . ($relative !== '' ? '/' . ltrim($relative, '/') : '');
  }

  /** Base URL of the Studio, used in links handed to MCP clients: ORPHIC_URL, else .echoes/data.json server.url, else local. */
  public static function url(): string
  {
    return rtrim((string) Echoes::setting('server.url', 'ORPHIC_URL', 'http://127.0.0.1:' . (Echoes::get('server.port') ?: 8082)), '/');
  }

  public static function ffmpeg(): ?string
  {
    $set = Echoes::setting('tools.ffmpeg', 'ORPHIC_FFMPEG');
    $bin = $set ?: 'ffmpeg';
    if (is_file($bin)) {
      return $bin;
    }
    // a build kept by Rune Liberation (php cast ffmpeg --install) comes before the system PATH
    if (!$set && ($kept = Liberation::find('ffmpeg', 'ffmpeg'))) {
      return $kept;
    }
    $lookup = PHP_OS_FAMILY === 'Windows' ? 'where ' : 'command -v ';
    $found = trim((string) @shell_exec($lookup . escapeshellarg($bin) . ' 2>' . (PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null')));
    $found = strtok($found, "\r\n") ?: '';
    return $found !== '' ? $found : null;
  }
}
