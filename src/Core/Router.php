<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $handler = $this->routes[$method][$path] ?? null;
        if ($handler === null) {
            $knownPath = isset($this->routes['GET'][$path]) || isset($this->routes['POST'][$path]);
            http_response_code($knownPath ? 405 : 404);
            render($knownPath ? 'errors/405' : 'errors/404');
            return;
        }
        $handler();
    }
}
