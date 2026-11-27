<?php

namespace Orphic\Mcp;

use Orphic\Composition;
use Orphic\Store;

/**
 * Resources
 *
 *   orphic://schema                 the composition schema
 *   orphic://recipes                the cookbook: every recipe with its steps
 *   orphic://recipes/{id}           one recipe: a working composition + its steps
 *   orphic://compositions/{id}      a saved composition
 */
class Resources
{
  public static function list(): array
  {
    $list = [[
      'uri' => 'orphic://schema',
      'name' => 'schema',
      'title' => 'Orphic composition schema',
      'mimeType' => 'application/json',
    ], [
      'uri' => 'orphic://recipes',
      'name' => 'recipes',
      'title' => 'Orphic recipes — step-by-step working compositions, from the basics to a full video',
      'mimeType' => 'application/json',
    ]];
    foreach (\Orphic\Recipes::all() as $r) {
      $list[] = [
        'uri' => 'orphic://recipes/' . $r['id'],
        'name' => $r['id'],
        'title' => $r['title'],
        'description' => $r['teaches'],
        'mimeType' => 'application/json',
      ];
    }
    foreach (Store::all() as $c) {
      $list[] = [
        'uri' => 'orphic://compositions/' . $c['id'],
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
      'uriTemplate' => 'orphic://recipes/{id}',
      'name' => 'recipe',
      'title' => 'Orphic recipe',
      'mimeType' => 'application/json',
    ], [
      'uriTemplate' => 'orphic://compositions/{id}',
      'name' => 'composition',
      'title' => 'Orphic composition',
      'mimeType' => 'application/json',
    ]];
  }

  public static function read(string $uri): array
  {
    if ($uri === 'orphic://schema') {
      $data = Composition::describe();
    } elseif ($uri === 'orphic://recipes') {
      $data = \Orphic\Recipes::all();
    } elseif (preg_match('#^orphic://recipes/([a-z0-9-]+)$#', $uri, $m) && ($r = \Orphic\Recipes::get($m[1]))) {
      $data = $r;
    } elseif (preg_match('#^orphic://compositions/([a-z0-9-]+)$#', $uri, $m) && ($c = Store::get($m[1]))) {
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
