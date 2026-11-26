<?php

namespace Orphic;

/**
 * EdgeTts
 *
 * Neural voices (Microsoft, e.g. id-ID-GadisNeural) through the Python package edge-tts,
 * run by a portable Python kept by Rune Liberation in @liberation/python@latest/
 * (or ORPHIC_PYTHON, or the Python of the system). `php cast voice --install` sets it up.
 *
 * edge-tts talks to the online service behind Microsoft Edge's Read Aloud. It is not an
 * official API and may change; edge-tts is kept up to date by its authors (pip --upgrade).
 */
class EdgeTts
{
  /** Bitrate of the MP3 edge-tts writes (audio-24khz-48kbitrate-mono-mp3). */
  public const BITRATE = 48000;

  /** Neural voices per language; the first one is the default (mirror of Orphic.EDGE_VOICES). */
  public const VOICES = [
    'id-ID' => ['id-ID-GadisNeural', 'id-ID-ArdiNeural'],
    'jv-ID' => ['jv-ID-SitiNeural', 'jv-ID-DimasNeural'],
    'su-ID' => ['su-ID-TutiNeural', 'su-ID-JajangNeural'],
    'ms-MY' => ['ms-MY-YasminNeural', 'ms-MY-OsmanNeural'],
    'en-US' => ['en-US-AriaNeural', 'en-US-GuyNeural', 'en-US-JennyNeural', 'en-US-EmmaMultilingualNeural', 'en-US-AndrewMultilingualNeural'],
    'en-GB' => ['en-GB-SoniaNeural', 'en-GB-RyanNeural'],
  ];

  /** The Python to use: ORPHIC_PYTHON / .echoes/data.json tools.python, the one kept by Liberation, then the system one. */
  public static function python(): ?string
  {
    $env = Echoes::setting('tools.python', 'ORPHIC_PYTHON');
    if ($env && is_file($env)) {
      return $env;
    }
    if ($kept = Liberation::find('python', 'python')) {
      return $kept;
    }
    foreach (PHP_OS_FAMILY === 'Windows' ? ['python', 'py'] : ['python3', 'python'] as $name) {
      $found = trim((string) @shell_exec((PHP_OS_FAMILY === 'Windows' ? 'where ' : 'command -v ') . $name
        . (PHP_OS_FAMILY === 'Windows' ? ' 2>NUL' : ' 2>/dev/null')));
      $found = strtok($found, "\r\n") ?: '';
      // the Windows Store stub "python.exe" opens the Store instead of running: skip WindowsApps
      if ($found !== '' && !str_contains($found, 'WindowsApps')) {
        return $found;
      }
    }
    return null;
  }

  /** Is edge-tts installed in that Python? Returns its version, or null. */
  public static function version(): ?string
  {
    $python = self::python();
    if (!$python) {
      return null;
    }
    [$code, $out] = Render::run([$python, '-c', 'import importlib.metadata as m; print(m.version("edge-tts"))']);
    return $code === 0 && $out ? trim(end($out)) : null;
  }

  /** pip install --upgrade edge-tts into the Python. Returns [ok, output lines]. */
  public static function install(?callable $line = null): array
  {
    $python = self::python();
    if (!$python) {
      return [false, ['Python not found — run: php cast voice --install']];
    }
    [$code, $out] = Render::run([$python, '-m', 'pip', 'install', '--upgrade', '--disable-pip-version-check', 'edge-tts']);
    if ($line) {
      foreach (array_slice($out, -6) as $l) {
        $line($l);
      }
    }
    return [$code === 0, $out];
  }

  /** The voice for settings: a full neural name, a part of one ("Ardi"), or the language default. */
  public static function voiceFor(string $voice, string $lang): string
  {
    if (preg_match('/^[a-z]{2,3}-[A-Z]{2}-\w+Neural$/', $voice)) {
      return $voice;
    }
    $list = self::VOICES[$lang] ?? self::VOICES['id-ID'];
    foreach ($list as $name) {
      if ($voice !== '' && stripos($name, $voice) !== false) {
        return $name;
      }
    }
    return $list[0];
  }

  /** Synthesize text into an MP3 file. Returns its duration in seconds. */
  public static function synthesize(string $text, string $voice, float $rate, float $pitch, string $file): float
  {
    $text = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', ' ', $text));
    if ($text === '') {
      throw new \InvalidArgumentException('Nothing to say: the text is empty');
    }
    $python = self::python();
    if (!$python) {
      throw new \RuntimeException('Python is not set up for neural voices — run: php cast voice --install');
    }
    $pct = (int) round(($rate - 1) * 100);
    $hz = (int) round(($pitch - 1) * 50);
    // "--rate=-10%" in one argument, so a minus sign is not read as an option
    [$code, $out] = Render::run([
      $python, '-m', 'edge_tts',
      '--voice', $voice,
      '--rate=' . ($pct >= 0 ? '+' : '') . $pct . '%',
      '--pitch=' . ($hz >= 0 ? '+' : '') . $hz . 'Hz',
      '--text', $text,
      '--write-media', $file,
    ]);
    if ($code !== 0 || !is_file($file) || filesize($file) < 64) {
      $message = trim(implode(' ', array_slice($out, -3)));
      if (str_contains($message, 'No module named edge_tts')) {
        $message = 'edge-tts is not installed — run: php cast voice --install';
      }
      throw new \RuntimeException('edge-tts failed: ' . ($message ?: "exit $code"));
    }
    return round(filesize($file) * 8 / self::BITRATE, 2);
  }
}
