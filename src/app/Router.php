<?php

declare(strict_types=1);

namespace App;

use Closure;

final class Router
{
    /** @var array<string, array{template: string, action: ?Closure}> */
    private array $routes = [];

    public function get(string $path, string $template, ?Closure $action = null): void
    {
        $this->routes[$this->normalize($path)] = [
            'template' => $template,
            'action' => $action,
        ];
    }

    /**
     * @return array{template: string, params: array}|null
     */
    public function dispatch(string $uri): ?array
    {
        $url = parse_url($uri, PHP_URL_PATH);

        if ($url === false) {
            return null;
        }

        $path = $this->normalize($url ?? '/');
        $route = $this->routes[$path] ?? null;

        if ($route === null) {
            return null;
        }

        if ($route['action'] !== null) {
            $params = $route['action']();
        } else {
            $params = [];
        }

        if ($params === null) {
            return null;
        }

        return [
            'template' => $route['template'],
            'params' => $params,
        ];
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
