<?php
/**
 * Front door of the bundle (dist/index.php), run before the page:
 *   /.well-known/oauth-*, /oauth/*   → Orphic\Auth (OAuth for MCP clients, the Studio login)
 *   not allowed (from outside, no token / session, once an owner password is set) → 401 or the login page
 *   /api/...   → dist/api.php (ExuraPHP, built from src/api.php)
 *   files      → served as they are (dist/assets/...)
 *   anything   → the page; ExuraJS shows the Studio, Voice, Sound or Music by the path
 *   /mcp       → the MCP endpoint (the connector URL; handled by the /api/mcp route inside)
 * From outside (a tunnel) only MCP is online: /mcp, OAuth (its login page) and the brand files; the rest is 404.
 * This machine keeps the whole Studio.
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rawPath = $path; // what the client asked for: from outside only /mcp is open, not /api/mcp
if (rtrim($path, '/') === '/mcp') {
  $query = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
  $_SERVER['REQUEST_URI'] = '/api/mcp' . ($query ? "?$query" : '');
  $path = '/api/mcp';
}

// the logo, favicons and the link preview image are public (login page, browsers, link crawlers)
if (PHP_SAPI === 'cli-server' && str_starts_with($path, '/assets/brand/') && is_file(__DIR__ . $path)) {
  return false;
}

require_once dirname(__DIR__) . '/vendor/autoload.php';
if (!\Orphic\Auth::reachable($rawPath)) {
  http_response_code(404);
  header('Content-Type: text/plain; charset=utf-8');
  echo 'Not found';
  return;
}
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
