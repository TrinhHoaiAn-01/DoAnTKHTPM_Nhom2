<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Router
{
    private array $routes = [];
    private string $currentPrefix = '';

    public function get(string $path, array $handler, array $middlewares = []): void
    {
        $this->add('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array $handler, array $middlewares = []): void
    {
        $this->add('POST', $path, $handler, $middlewares);
    }

    public function group(string $prefix, callable $callback): void
    {
        $previous = $this->currentPrefix;
        $this->currentPrefix .= rtrim($prefix, '/');
        $callback($this);
        $this->currentPrefix = $previous;
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes[$method] ?? [] as $route) {
            $matches = $this->match($route['pattern'], $path);
            if ($matches === null) {
                continue;
            }

            foreach ($route['middlewares'] as $middleware) {
                if (!$this->runMiddleware($middleware, $request)) {
                    return;
                }
            }

            [$class, $action] = $route['handler'];
            $controller = new $class();
            $controller->{$action}($request, $matches);
            return;
        }

        http_response_code(404);
        echo '404 - Không tìm thấy trang';
    }

    private function add(string $method, string $path, array $handler, array $middlewares): void
    {
        $fullPath = $this->normalizePath($this->currentPrefix . '/' . ltrim($path, '/'));
        $this->routes[$method][] = [
            'pattern' => $fullPath,
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    private function normalizePath(string $path): string
    {
        $normalized = preg_replace('#/+#', '/', $path) ?: '/';
        $normalized = rtrim($normalized, '/');

        return $normalized === '' ? '/' : $normalized;
    }

    private function match(string $pattern, string $path): ?array
    {
        $paramNames = [];
        $regex = preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_-]*)\}/',
            static function (array $matches) use (&$paramNames): string {
                $paramNames[] = $matches[1];
                return '([^/]+)';
            },
            $pattern
        );

        $regex = '#^' . $regex . '$#';

        if (!preg_match($regex, $path, $matches)) {
            return null;
        }

        array_shift($matches);
        $params = [];
        foreach ($paramNames as $index => $name) {
            $params[$name] = urldecode($matches[$index] ?? '');
        }

        return $params;
    }

    private function runMiddleware(string $middleware, Request $request): bool
    {
        return match ($middleware) {
            'auth' => Auth::ensureAuthenticated($request),
            'guest' => Auth::ensureGuest($request),
            'admin' => Auth::ensureAdmin($request),
            default => throw new RuntimeException("Unknown middleware: {$middleware}"),
        };
    }
}
