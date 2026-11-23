<?php
/**
 * Front door of Cineva (router for `php cast serve` / `php -S`, or the index of any PHP host).
 *
 *   /api/...   → api/routes.php (ExuraPHP)
 *   files      → served as they are
 *   /narrator  → narrator.html, /music → music.html
 *   anything   → the Studio (index.html)
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api/') || str_starts_with(ltrim($_SERVER['QUERY_STRING'] ?? '', '/'), 'api/')) {
  require dirname(__DIR__) . '/api/routes.php';
  return;
}

if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) {
  return false; // let the built-in server send the static file
}

header('Content-Type: text/html; charset=utf-8');
$page = ['/narrator' => '/narrator.html', '/music' => '/music.html'][rtrim($path, '/')] ?? '/index.html';
readfile(__DIR__ . $page);
