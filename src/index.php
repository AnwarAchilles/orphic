<?php
/**
 * Front door of the bundle (dist/index.php), run before the page:
 *   /.well-known/oauth-*, /oauth/*   → Orphic\Auth (OAuth for MCP clients, the Studio login)
 *   not allowed (from outside, no token / session, once an owner password is set) → 401 or the login page
 *   /api/...   → dist/api.php (ExuraPHP, built from src/api.php)
 *   files      → served as they are (dist/assets/...)
 *   anything   → the page; ExuraJS shows the Studio, Voice, Sound or Music by the path
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

require_once dirname(__DIR__) . '/vendor/autoload.php';
if (\Orphic\Auth::route($path)) {
  return;
}
if (!\Orphic\Auth::allowed()) {
  \Orphic\Auth::deny($path);
  return;
}

if (str_starts_with($path, '/api/') || str_starts_with(ltrim($_SERVER['QUERY_STRING'] ?? '', '/'), 'api/')) {
  require __DIR__ . '/api.php';
  return;
}

if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) {
  return false; // let the built-in server send the static file
}

header('Content-Type: text/html; charset=utf-8');
