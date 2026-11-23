<?php
/* RUNE 1.21.142 | Created By @anwarachilles */
/* RUNE 1.11 | Created By @anwarachilles */
/* 
 * E X U R A - 1.1.0
 * 
 * created by | Anwar Achilles
 * 
 * */
class ExuraEnvironment {

  // rebased by Exura::configure(); mode: 'development' (default) | 'production'
  public static $configure = [
    'version'=> '1.1.0',
    'url'=> '',
    'mode'=> 'development',
  ];
  public static $method = [];
  public static $response = [];
  public static $notice = [];
  
  
  public static function initialize() {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    self::$configure['url'] = $scheme . "://" . $host . ($path ? $path . '/' : '/');
    self::setResponse(self::getTrace(), [
      'url'=> self::$configure['url'],
      'state'=> http_response_code(),
      'route'=> self::getRoute(),
      'method'=> self::getMethod(),
      'request'=> self::getRequest(),
      'referer'=> $_SERVER['HTTP_REFERER'] ?? '',
    ]);
  }

  public static function isJson($string) {
    json_decode($string);
    return json_last_error() === JSON_ERROR_NONE;
  }

  public static function getRequest() {
    return $_SERVER['REQUEST_METHOD'] ?? null;
  }
  public static function getRoute() {
    $uriQuery = $_SERVER['QUERY_STRING'] ?? '';
    $uriPath  = $_SERVER['REQUEST_URI'] ?? '';
    if (preg_match('/^(\/{1,2}[^\?&]*)/', $uriQuery, $m)) {
      $route = $m[1];
    } else {
      $parsed = parse_url($uriPath);
      $route = $parsed['path'] ?? '';
    }
    return preg_replace('/^\/+/', '', $route);
  }
  public static function getMethod() {
    $method   = [];
    $uriQuery = $_SERVER['QUERY_STRING'] ?? '';
    $rawInput = file_get_contents('php://input');
    if (self::isJson($rawInput)) {
      $method = json_decode($rawInput, true) ?? [];
    } else {
      parse_str($rawInput, $method);
    }
    if (!empty($_POST)) {
      $method = $_POST;
    }
    if (!empty($_GET)) {
      $method = array_merge($method, $_GET);
    }
    if (!empty($uriQuery) && preg_match('/(^|&)\w+=/', $uriQuery)) {
      parse_str($uriQuery, $extra);
      $method = array_merge($method, $extra);
    }
    // drop the route key from "?/route" and normalize keys
    $normalized = [];
    foreach ($method as $key => $val) {
      if (str_starts_with((string) $key, '/')) continue;
      $normalized[$key] = $val;
    }
    return $normalized;
  }

  public static function setError() {
    set_error_handler(function($errno, $errstr, $errfile, $errline) {
      // respect error_reporting() and the @ operator
      if (!(error_reporting() & $errno)) {
        return true;
      }
      $error = [
        'type'    => $errno,
        'message' => $errstr,
        'file'    => $errfile,
        'line'    => $errline,
      ];
      // deprecations and notices are noted in the trace; the response keeps going
      if (in_array($errno, [E_DEPRECATED, E_USER_DEPRECATED, E_NOTICE, E_USER_NOTICE], true)) {
        ExuraEnvironment::$notice[] = $error;
        ExuraEnvironment::setTrace('notice', ExuraEnvironment::$notice);
        return true;
      }
      // warnings and errors answer 500
      ExuraEnvironment::setResponse('error', $error);
      return true;
    });
    set_exception_handler(function($e) {
      ExuraEnvironment::setResponse('error', [
        'type'    => get_class($e),
        'code'    => $e->getCode(),
        'message' => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine(),
      ]);
    });
  }

  
  
  public static function setMethod() {
    self::$method = self::getMethod();
  }
  public static function setResponse($key, $data = null) {
    if (is_string($key)) {
      if (isset(self::$response[$key]) && is_array(self::$response[$key]) && is_array($data)) {
        self::$response[$key] = array_merge(self::$response[$key], $data);
      } else {
        self::$response[$key] = $data;
      }
    } elseif (is_array($key)) {
      self::$response = array_merge(self::$response, $key);
    }
  }
  public static function getTrace() {
    return 'E X U R A - ' . self::$configure['version'];
  }
  public static function isProduction() {
    return (self::$configure['mode'] ?? 'development') === 'production';
  }
  // the answer as it leaves: development keeps the trace and the full error;
  // production drops the trace and keeps only a message a client may see
  public static function getResponse() {
    $response = self::$response;
    if (!self::isProduction()) {
      return $response;
    }
    unset($response[self::getTrace()]);
    if (isset($response['error'])) {
      $code = http_response_code();
      $response['error'] = [
        'message' => ($code >= 500 || !is_array($response['error']))
          ? 'Internal Server Error'
          : ($response['error']['message'] ?? 'Error'),
      ];
    }
    return $response;
  }
  public static function setTrace($key, $value) {
    self::setResponse(self::getTrace(), [$key=>$value]);
  }



  // the whole route must match from its start; '*' matches the rest (user/* -> user/42)
  public static function matchRoute($pattern) {
    $currentRoute = trim(self::getRoute(), '/');
    // drop the script path (exura-dev/index.php) or its folder (exura-dev) in front of the route
    $script = trim($_SERVER['SCRIPT_NAME'] ?? '', '/');
    foreach ([$script, trim(dirname($script), '/.')] as $prefix) {
      if ($prefix !== '' && str_starts_with($currentRoute . '/', $prefix . '/')) {
        $currentRoute = trim(substr($currentRoute, strlen($prefix)), '/');
        break;
      }
    }
    $parts = array_map(fn($part) => preg_quote($part, '/'), explode('*', trim($pattern, '/')));
    return (bool) preg_match('/^' . implode('.*', $parts) . '$/i', $currentRoute);
  }

  public static function matchRequest($methods) {
    $current = strtoupper(self::getRequest() ?? '');
    
    if (is_string($methods)) {
      $methods = [$methods];
    }
    $methods = array_map('strtoupper', $methods);
    return in_array($current, $methods, true);
  }


}
class Exura {
  // rebase the settings: Exura::configure(['mode' => 'production'])
  public static function configure( $options = [] ) {
    ExuraEnvironment::$configure = array_merge(ExuraEnvironment::$configure, $options);
    return ExuraEnvironment::$configure;
  }
  // $request: 'GET' or a list ['PUT', 'PATCH']; $route: 'notes', 'user/*'
  public static function module($request, $route, $execute) {
    $request = is_array($request) ? array_map('strtoupper', $request) : strtoupper($request);
    ExuraEnvironment::initialize();
    if (ExuraEnvironment::matchRequest($request)) {
      if (ExuraEnvironment::matchRoute($route)) {
        
        ExuraEnvironment::setMethod();
        ExuraEnvironment::setError(); // errors of the route become JSON
        try {
          self::state(200);
          ExuraEnvironment::setResponse($execute());
        } catch (\Throwable $e) {
          ExuraEnvironment::setResponse('error', [
            'type'    => get_class($e),
            'code'    => $e->getCode(),
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
          ]);
        }
        if (isset(ExuraEnvironment::$response['error'])) {
          self::state(500);
        }
        self::return([]);
      }
    }
  }

  public static function header( $list ) {
    foreach ($list as $value) {
      header($value);
    }
  }
  // method('key', $default) reads one value; method() returns every value of the request
  public static function method( $key = null, $fail = false ) {
    $getMethod = count(ExuraEnvironment::$method) > 0 ? ExuraEnvironment::$method : ExuraEnvironment::getMethod();
    if ($key === null) {
      return $getMethod;
    }
    return $getMethod[$key] ?? $fail;
  }
  public static function state( $code ) {
    http_response_code($code);
    ExuraEnvironment::setResponse('state', $code);
    ExuraEnvironment::setTrace('state', $code);
  }
  public static function data( $key, $data = null ) {
    ExuraEnvironment::setResponse('data', [$key => $data]);
  }
  public static function return( $data, $code = null ) {
    ExuraEnvironment::setResponse($data);
    ExuraEnvironment::setTrace('method', ExuraEnvironment::$method);
    if (!empty($code)) {
      self::state($code);
    }
    if (isset($_SERVER['REQUEST_TIME_FLOAT'])) {
      ExuraEnvironment::setTrace('time', round((microtime(true) - $_SERVER['REQUEST_TIME_FLOAT']) * 1000, 1) . 'ms');
    }
    if (!headers_sent()) {
      header('Content-Type: application/json');
    }
    echo json_encode(ExuraEnvironment::getResponse(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
  }
  // call after all modules: answers 404 JSON when no route matched
  public static function fallback( $data = [], $code = 404 ) {
    ExuraEnvironment::initialize();
    ExuraEnvironment::setResponse('error', [
      'message' => 'Route not found',
      'route'   => ExuraEnvironment::getRoute(),
    ]);
    self::return($data, $code);
  }

}
/**
 * Cineva HTTP API — shaped with ExuraPHP.
 * Built with ExuraPHP (src/vessel/exura.php) into dist/api.php by `php cast build`;
 * dist/index.php hands it every /api/* request.
 *
 * Every route answers JSON (Exura::module). The MCP route speaks raw JSON-RPC, and
 * the file route streams the rendered video, so both of them leave on their own.
 */

use Cineva\Cineva;
use Cineva\Composition;
use Cineva\Mcp\Server;
use Cineva\Music;
use Cineva\Narration;
use Cineva\Render;
use Cineva\Store;

// dist/api.php → the project root is one folder up
require_once dirname(__DIR__) . '/vendor/autoload.php';
if (!class_exists('Exura')) {
  require_once __DIR__ . '/vessel/exura.php'; // src/api.php run unbundled
}

Exura::configure(['mode' => getenv('CINEVA_MODE') ?: 'development']);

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
    'name'    => Cineva::NAME,
    'version' => Cineva::VERSION,
    'schema'  => Composition::SCHEMA,
    'ffmpeg'  => Cineva::ffmpeg() !== null,
    'voices'  => \Cineva\EdgeTts::version() !== null, // neural voices (edge-tts) ready
    'formats' => Render::FORMATS,
    'mcp'     => Cineva::url() . '/api/mcp',
  ]];
});

Exura::module('GET', 'api/schema', fn() => ['data' => Composition::describe()]);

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
  return ['data' => $c];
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
// neural voices with edge-tts: the voices of a saved composition (scenes that need one, or `only`)
Exura::module('POST', 'api/narration/generate', function () {
  $c = Store::get((string) Exura::method('id', ''));
  if (!$c) {
    Exura::return(['error' => ['message' => 'Composition not found — save it first']], 404);
  }
  $only = Exura::method('only', null);
  [$c, $done] = Narration::generate($c, is_array($only) ? array_map('intval', $only) : null, (bool) Exura::method('all', false));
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
    (string) Exura::method('audio', '')
  )];
});

/*
 * M U S I C  —  free background music (Openverse: CC0 / Public Domain / CC BY) and the local library
 */
Exura::module('GET', 'api/music/search', fn() => ['data' => Music::search(
  (string) Exura::method('q', ''), (int) Exura::method('page', 1), Exura::method('length', null) ?: null)]);

Exura::module('GET', 'api/music', fn() => ['data' => Music::library()]);

Exura::module('POST', 'api/music/download', fn() => ['data' => Music::download((string) Exura::method('id', ''))]);

// put a library track on a composition as its background music: {composition, file, volume, duck, fadeIn, fadeOut, loop}
Exura::module('POST', 'api/music/use', function () {
  $args = (array) Exura::method();
  return ['data' => Music::use((string) ($args['composition'] ?? ''), (string) ($args['file'] ?? ''), $args)];
});

Exura::module('DELETE', 'api/music', fn() => ['data' => ['removed' => Music::remove((string) Exura::method('file', ''))]]);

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

Exura::module('GET', 'api/renders', fn() => ['data' => Render::jobs((int) Exura::method('limit', 20))]);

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