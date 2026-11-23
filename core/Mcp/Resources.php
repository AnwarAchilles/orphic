<?php

namespace Cineva\Mcp;

use Cineva\Composition;
use Cineva\Store;

/**
 * Resources
 *
 *   cineva://schema                 the composition schema
 *   cineva://compositions/{id}      a saved composition
 */
class Resources
{
  public static function list(): array
  {
    $list = [[
      'uri' => 'cineva://schema',
      'name' => 'schema',
      'title' => 'Cineva composition schema',
      'mimeType' => 'application/json',
    ]];
    foreach (Store::all() as $c) {
      $list[] = [
        'uri' => 'cineva://compositions/' . $c['id'],
        'name' => $c['id'],
        'title' => $c['title'],
        'description' => "{$c['width']}x{$c['height']} @{$c['fps']}fps, {$c['duration']}s",
        'mimeType' => 'application/json',
      ];
    }
    return $list;
  }

  public static function templates(): array
  {
    return [[
      'uriTemplate' => 'cineva://compositions/{id}',
      'name' => 'composition',
      'title' => 'Cineva composition',
      'mimeType' => 'application/json',
    ]];
  }

  public static function read(string $uri): array
  {
    if ($uri === 'cineva://schema') {
      $data = Composition::describe();
    } elseif (preg_match('#^cineva://compositions/([a-z0-9-]+)$#', $uri, $m) && ($c = Store::get($m[1]))) {
      $data = $c;
    } else {
      throw new RpcException(-32002, 'Resource not found', ['uri' => $uri]);
    }
    return ['contents' => [[
      'uri' => $uri,
      'mimeType' => 'application/json',
      'text' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
    ]]];
  }
}
