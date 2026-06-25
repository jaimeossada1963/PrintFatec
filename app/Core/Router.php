<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Roteador HTTP minimalista com parâmetros numéricos.
 */
final class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->add('GET', $path, $action);
    }

    public function post(string $path, array $action): void
    {
        $this->add('POST', $path, $action);
    }

    private function add(string $method, string $path, array $action): void
    {
        $pattern = preg_replace('#\{id\}#', '([0-9]+)', $path);
        $this->routes[] = [$method, '#^' . $pattern . '$#', $action];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base = parse_url((require BASE_PATH . '/config/app.php')['url'], PHP_URL_PATH) ?: '';
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base)) ?: '/';
        }

        foreach ($this->routes as [$routeMethod, $pattern, $action]) {
            if ($method !== $routeMethod || !preg_match($pattern, $path, $matches)) {
                continue;
            }

            array_shift($matches);
            [$controller, $handler] = $action;
            (new $controller())->{$handler}(...array_map('intval', $matches));
            return;
        }

        http_response_code(404);
        View::render('errors/404', [], 'layouts/auth');
    }
}

