<?php
/**
 * Orphic HTTP API — shaped with ExuraPHP.
 * Built with ExuraPHP (src/vessel/exura.php) into dist/api.php by `php cast build`;
 * dist/index.php hands it every /api/* request.
 *
 * Every route answers JSON (Exura::module). The MCP route speaks raw JSON-RPC, and
 * the file route streams the rendered video, so both of them leave on their own.
 */

use Orphic\Orphic;
use Orphic\Composition;
use Orphic\Mcp\Server;
use Orphic\Media;
use Orphic\Music;
use Orphic\Narration;
use Orphic\Render;
use Orphic\Store;
use Orphic\Story;
use Orphic\Echoes;

// dist/api.php → the project root is one folder up
require_once dirname(__DIR__) . '/vendor/autoload.php';
if (!class_exists('Exura')) {
  require_once __DIR__ . '/vessel/exura.php'; // src/api.php run unbundled
}

// mode: ORPHIC_MODE, else .echoes/data.json server.mode ("production" hides the request trace in answers)
Exura::configure(['mode' => Echoes::setting('server.mode', 'ORPHIC_MODE', 'development')]);

// a frame upload carries megabytes of base64; answer it first and without echoing the request back
Exura::module('POST', 'api/render/frame', function () {
  Exura::configure(['mode' => 'production']);
  // raw image bytes (?job=&index=, Content-Type: image/png) — or the older JSON {job, index, image: data URL}
  if (isset($_GET['job']) && str_starts_with((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'image/')) {
    return ['data' => Render::frameBytes((string) $_GET['job'], (int) ($_GET['index'] ?? -1), (string) file_get_contents('php://input'))];
  }
  return ['data' => Render::frame((string) Exura::method('job', ''), (int) Exura::method('index', -1), (string) Exura::method('image', ''))];
});

/*
 * M C P  —  Streamable HTTP transport (JSON answers, no server-sent stream)
 */
Exura::module('POST', 'api/mcp', function () {
  $answer = Server::handleJson((string) file_get_contents('php://input'));
  header('Content-Type: application/json');
  if ($answer === null) {
    http_response_code(202); // a notification or a response: accepted, nothing to say
    exit;
  }
  http_response_code(200);
  echo $answer;
  exit;
});
Exura::module(['GET', 'DELETE'], 'api/mcp', function () {
  header('Allow: POST');
  Exura::return(['error' => ['message' => 'This MCP endpoint answers POST requests with JSON (no SSE stream).']], 405);
});

/*
 * S T A T U S
 */
Exura::module('GET', 'api/status', function () {
  return ['data' => [
    'name'    => Orphic::NAME,
    'version' => Orphic::VERSION,
    'schema'  => Composition::SCHEMA,
    'ffmpeg'  => Orphic::ffmpeg() !== null,
    'voices'  => \Orphic\EdgeTts::version() !== null, // neural voices (edge-tts) ready
    'formats' => Render::FORMATS,
    'mcp'     => Orphic::url() . '/mcp',
  ]];
});

Exura::module('GET', 'api/schema', fn() => ['data' => Composition::describe()]);

/*
 * D O C S  —  the project's documents as Markdown (the ⓘ button, bottom left: /docs?name=…)
 */
Exura::module('GET', 'api/docs', function () {
  $files = ['readme' => 'README.md', 'composition' => 'COMPOSITION.md', 'changelog' => 'CHANGELOG.md', 'journey' => 'JOURNEY.md'];
  $name = strtolower((string) ($_GET['name'] ?? 'readme'));
  $file = Orphic::path($files[$name] ?? '');
  if (!isset($files[$name]) || !is_file($file)) {
    Exura::return(['error' => ['message' => 'Document not found']], 404);
  }
  return ['data' => ['name' => $name, 'file' => $files[$name], 'text' => (string) file_get_contents($file), 'updatedAt' => date('c', (int) filemtime($file))]];
});

/*
 * C O M P O S I T I O N S
 */
Exura::module('GET', 'api/compositions', fn() => ['data' => Store::all()]);

Exura::module('GET', 'api/composition', function () {
  $c = Store::get((string) Exura::method('id', ''));
  if (!$c) {
    Exura::return(['error' => ['message' => 'Composition not found']], 404);
  }
  return ['data' => $c];
});

Exura::module(['POST', 'PUT'], 'api/composition', function () {
  $body = Exura::method();
  $input = isset($body['composition']) && is_array($body['composition']) ? $body['composition'] : $body;
  [$c, $errors] = Store::save($input);
  if ($errors) {
    Exura::return(['error' => ['message' => 'Invalid composition', 'errors' => $errors]], 422);
  }
  return ['data' => $c, 'notes' => Store::$notes]; // notes: audio links that could not be imported
});

Exura::module('POST', 'api/validate', function () {
  $c = Composition::normalize(Exura::method());
  return ['data' => ['valid' => !($errors = Composition::validate($c)), 'errors' => $errors, 'frames' => Composition::frames($c)]];
});

Exura::module('DELETE', 'api/composition', function () {
  if (!Store::delete((string) Exura::method('id', ''))) {
    Exura::return(['error' => ['message' => 'Composition not found']], 404);
  }
  return ['data' => ['deleted' => true]];
});

/*
 * N A R R A T I O N  —  voice-over recorded in the browser
 */
// neural voices with edge-tts: the voices of a saved composition (every one that needs it, or `only` scene indexes / `voices` ids)
Exura::module('POST', 'api/narration/generate', function () {
  $c = Store::get((string) Exura::method('id', ''));
  if (!$c) {
    Exura::return(['error' => ['message' => 'Composition not found — save it first']], 404);
  }
  $only = Exura::method('only', null);
  $voices = Exura::method('voices', null);
  [$c, $done] = Narration::generate($c, is_array($only) ? array_map('intval', $only) : null, (bool) Exura::method('all', false),
    null, is_array($voices) ? array_map('strval', $voices) : null);
  [$c, $errors] = Store::save($c);
  if ($errors) {
    Exura::return(['error' => ['message' => 'Invalid composition', 'errors' => $errors]], 422);
  }
  return ['data' => ['generated' => $done, 'composition' => $c, 'warnings' => Composition::warnings($c)]];
});

// hear a neural voice without keeping it: answers audio/mpeg
Exura::module('POST', 'api/narration/preview', function () {
  $mp3 = Narration::preview(Composition::voiceOf((array) Exura::method(), Composition::NARRATOR));
  header('Content-Type: audio/mpeg');
  header('Content-Length: ' . strlen($mp3));
  echo $mp3;
  exit;
});

Exura::module('POST', 'api/narration', function () {
  Exura::configure(['mode' => 'production']); // do not echo the audio back in the trace
  return ['data' => Narration::save(
    (string) Exura::method('composition', ''),
    (string) Exura::method('scene', ''),
    (string) Exura::method('hash', ''),
    (string) Exura::method('audio', ''),
    (string) Exura::method('voice', '') // a timeline voice id (composition.voices), else the scene narration
  )];
});

/*
 * S T O R I E S  —  the pre-production: script, scenes, music, first images → a composition
 */
Exura::module('GET', 'api/stories', fn() => ['data' => Story::all()]);

Exura::module('GET', 'api/story', function () {
  $s = Story::get((string) Exura::method('id', ''));
  if (!$s) {
    Exura::return(['error' => ['message' => 'Story not found']], 404);
  }
  return ['data' => $s];
});

Exura::module('POST', 'api/story', function () {
  [$s, $errors] = Story::save((array) Exura::method());
  if ($errors) {
    Exura::return(['error' => ['message' => 'Invalid story', 'errors' => $errors]], 422);
  }
  return ['data' => $s];
});

Exura::module('DELETE', 'api/story', fn() => ['data' => ['deleted' => Story::delete((string) ($_GET['id'] ?? Exura::method('id', '')))]]);

/*
 * M E D I A  —  images / videos / audio of compositions: remote files cached locally, byte ranges for seeking
 */
Exura::module('GET', 'api/media', function () {
  $file = Media::local((string) ($_GET['src'] ?? ''));
  if (!$file) {
    Exura::return(['error' => ['message' => 'Media not found (or the download failed)']], 404);
  }
  if (isset($_GET['h'])) {
    $file = Media::proxy($file, (int) $_GET['h']); // videos: the light, seekable edit proxy
  }
  Media::stream($file);
});

/*
 * A S S E T S  —  your media library (dist/assets/media): list, upload (raw body), delete
 */
Exura::module('GET', 'api/assets', fn() => ['data' => Media::library()]);

Exura::module('POST', 'api/assets', function () {
  Exura::configure(['mode' => 'production']); // never echo the uploaded bytes back
  return ['data' => Media::upload((string) ($_GET['name'] ?? 'file'), (string) file_get_contents('php://input'))];
});

Exura::module('DELETE', 'api/assets', fn() => ['data' => ['removed' => Media::remove((string) ($_GET['src'] ?? Exura::method('src', '')))]]);

// add from a link: {url} → downloaded once into dist/assets/media/remote/
Exura::module('POST', 'api/assets/url', fn() => ['data' => Media::fetch((string) Exura::method('url', ''))]);

/*
 * M U S I C  &  S O U N D  —  free background music and sound effects (Openverse: CC0 / Public Domain / CC BY)
 * and their local libraries; `kind` = music (default, dist/assets/music) | sound (dist/assets/sounds)
 */
$kind = fn() => (string) (Exura::method('kind', 'music') ?: 'music');

Exura::module('GET', 'api/music/search', fn() => ['data' => Music::search(
  (string) Exura::method('q', ''), (int) Exura::method('page', 1), Exura::method('length', null) ?: null, $kind())]);

Exura::module('GET', 'api/music', fn() => ['data' => Music::library($kind())]);

Exura::module('POST', 'api/music/download', fn() => ['data' => Music::download((string) Exura::method('id', ''), $kind())]);

// your own file into the library: raw body, ?name=&kind=
Exura::module('POST', 'api/music/upload', function () {
  Exura::configure(['mode' => 'production']); // never echo the uploaded bytes back
  return ['data' => Music::upload((string) ($_GET['name'] ?? 'audio'), (string) file_get_contents('php://input'), (string) ($_GET['kind'] ?? 'music') ?: 'music')];
});

// add from a link: {src: "https://…/x.mp3" | "openverse:<id>", kind} → the library
Exura::module('POST', 'api/music/import', function () use ($kind) {
  $entry = Music::import((string) Exura::method('src', ''), $kind());
  if (!$entry) {
    Exura::return(['error' => ['message' => 'Paste a direct audio link (https://…mp3) or openverse:<id>']], 422);
  }
  return ['data' => $entry];
});

// put a library track on a composition as its background music: {composition, file, volume, duck, fadeIn, fadeOut, loop}
Exura::module('POST', 'api/music/use', function () {
  $args = (array) Exura::method();
  return ['data' => Music::use((string) ($args['composition'] ?? ''), (string) ($args['file'] ?? ''), $args)];
});

Exura::module('DELETE', 'api/music', fn() => ['data' => ['removed' => Music::remove((string) Exura::method('file', ''), $kind())]]);

/*
 * R E N D E R  —  the browser draws, FFmpeg encodes
 */
Exura::module('POST', 'api/render/start', function () {
  $composition = Exura::method('composition', null);
  if (!is_array($composition)) {
    $composition = Store::get((string) Exura::method('id', ''));
  }
  if (!$composition) {
    Exura::return(['error' => ['message' => 'Send a "composition" object or the "id" of a saved one']], 422);
  }
  return ['data' => Render::start($composition, (string) Exura::method('format', 'mp4'))];
});

Exura::module('POST', 'api/render/finish', function () {
  $job = (string) Exura::method('job', '');
  $format = Exura::method('format', null);
  $meta = Render::finish($job, $format ? (string) $format : null);
  unset($meta['path']);
  $meta['url'] = 'api/render/file?job=' . rawurlencode($job);
  return ['data' => $meta];
});

Exura::module('GET', 'api/render/job', function () {
  $meta = Render::meta((string) Exura::method('job', ''));
  unset($meta['path']);
  return ['data' => $meta];
});

Exura::module('GET', 'api/renders', function () {
  // the Movies page: every job with a link to its file
  return ['data' => array_map(function ($j) {
    if (($j['status'] ?? '') === 'done') {
      $j['url'] = 'api/render/file?job=' . rawurlencode($j['job']);
      $file = Render::output($j['job']);
      $j['bytes'] = $file ? filesize($file) : null;
    }
    return $j;
  }, Render::jobs((int) Exura::method('limit', 200)))];
});

Exura::module('DELETE', 'api/render', fn() => ['data' => ['removed' => Render::remove((string) ($_GET['job'] ?? Exura::method('job', '')))]]);

Exura::module('GET', 'api/render/file', function () {
  $file = Render::output((string) Exura::method('job', ''));
  if (!$file) {
    Exura::return(['error' => ['message' => 'Render output not found']], 404);
  }
  $types = ['mp4' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime', 'gif' => 'image/gif', 'zip' => 'application/zip'];
  header('Content-Type: ' . ($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
  header('Content-Length: ' . filesize($file));
  header('Content-Disposition: ' . (Exura::method('download', false) ? 'attachment' : 'inline') . '; filename="' . basename($file) . '"');
  readfile($file);
  exit;
});

Exura::fallback();
