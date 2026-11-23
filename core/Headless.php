<?php

namespace Cineva;

/**
 * Headless
 *
 * Renders a composition without a person at the Studio: tools/render.mjs starts a
 * private PHP server, opens the Studio in headless Chromium (Playwright), lets the
 * browser engine send every frame to the render API and waits for FFmpeg's file.
 */
class Headless
{
  /**
   * @param callable|null $progress receives each progress line printed by the renderer
   * @return array{ok: bool, error?: string, path?: string, bytes?: int, job?: string}
   */
  public static function render(string $id, string $format = 'mp4', ?callable $progress = null): array
  {
    $node = getenv('CINEVA_NODE') ?: 'node';
    $script = Cineva::path('tools/render.mjs');
    $command = implode(' ', [
      escapeshellarg($node),
      escapeshellarg($script),
      '--id=' . escapeshellarg($id),
      '--format=' . escapeshellarg($format),
      '--php=' . escapeshellarg(PHP_BINARY),
    ]);

    $process = @proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, Cineva::root());
    if (!is_resource($process)) {
      return ['ok' => false, 'error' => 'Could not start Node.js (set CINEVA_NODE to its path)'];
    }
    fclose($pipes[0]);

    // progress arrives on stderr, the final JSON on stdout
    $stderr = '';
    while (($line = fgets($pipes[2])) !== false) {
      $stderr .= $line;
      if ($progress) {
        $progress(rtrim($line));
      }
    }
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($process);

    $lines = array_filter(explode("\n", trim((string) $stdout)));
    $result = json_decode((string) end($lines), true);
    if (!is_array($result)) {
      $tail = trim(implode("\n", array_slice(explode("\n", trim($stderr)), -4)));
      return ['ok' => false, 'error' => $tail !== '' ? $tail : "Renderer exited with code $code"];
    }
    return $result;
  }
}
