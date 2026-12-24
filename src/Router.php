<?php

declare(strict_types=1);

final class Router
{
    /** @var array<string, string> */
    private array $routes = [];

    public function get(string $path, string $template): void
    {
        $this->routes[$this->normalize($path)] = $template;
    }

    public function dispatch(string $uri): ?string
    {
        $url = parse_url($uri, PHP_URL_PATH);

        if ($url === false) {
            return null;
        }

        $path = $this->normalize($url ?? '/');

        return $this->routes[$path] ?? null;
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
