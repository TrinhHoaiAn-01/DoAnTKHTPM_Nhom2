<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $basePath = \app_base_path();

        if ($basePath !== '' && $path === $basePath) {
            return '/';
        }

        if ($basePath !== '' && str_starts_with($path, $basePath . '/')) {
            $path = substr($path, strlen($basePath));
        }

        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        $data = $this->all();
        return $data[$key] ?? $default;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    public function all(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $input = $_POST;

        if (stripos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw ?: '[]', true);
            if (is_array($decoded)) {
                $input = array_merge($input, $decoded);
            }
        }

        return $input;
    }

    public function only(array $keys): array
    {
        $data = $this->all();
        $filtered = [];

        foreach ($keys as $key) {
            $filtered[$key] = $data[$key] ?? null;
        }

        return $filtered;
    }

    public function expectsJson(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return str_starts_with($this->path(), '/api') || stripos($accept, 'application/json') !== false;
    }
}
