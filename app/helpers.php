<?php

declare(strict_types=1);

use App\Core\Auth;

function config(string $key, mixed $default = null): mixed
{
    $config = $GLOBALS['app_config'] ?? [];
    $segments = explode('.', $key);
    $value = $config;

    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }

        $value = $value[$segment];
    }

    return $value;
}

function base_url(string $path = ''): string
{
    $base = app_base_path();
    $path = ltrim($path, '/');

    if ($base === '') {
        return $path === '' ? '/' : '/' . $path;
    }

    return $path === '' ? $base : $base . '/' . $path;
}

function normalize_image_reference(?string $value): string
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    $value = str_replace('\\', '/', $value);

    if (preg_match('/^(?:data|blob):/i', $value) === 1 || str_starts_with($value, '//')) {
        return $value;
    }

    $parts = parse_url($value);
    if ($parts === false) {
        return $value;
    }

    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    if ($scheme !== '' && !in_array($scheme, ['http', 'https'], true)) {
        return $value;
    }

    if ($scheme !== '' && !is_internal_host((string) ($parts['host'] ?? ''))) {
        return $value;
    }

    $path = (string) ($parts['path'] ?? '');
    if ($path === '') {
        return $value;
    }

    $path = preg_replace('#^(?:\./)+#', '', $path) ?? $path;
    $path = ltrim($path, '/');

    $basePath = trim(app_base_path(), '/');
    if ($basePath !== '' && str_starts_with($path, $basePath . '/')) {
        $path = substr($path, strlen($basePath) + 1);
    } elseif ($path === $basePath) {
        $path = '';
    }

    if (str_starts_with($path, 'public/')) {
        $path = substr($path, 7);
    }

    $path = normalize_internal_image_path($path);
    if ($path === '') {
        return '';
    }

    $suffix = '';
    if (($parts['query'] ?? '') !== '') {
        $suffix .= '?' . $parts['query'];
    }

    if (($parts['fragment'] ?? '') !== '') {
        $suffix .= '#' . $parts['fragment'];
    }

    return $path . $suffix;
}

function normalize_internal_image_path(string $path): string
{
    $path = preg_replace('#/+#', '/', str_replace('\\', '/', trim($path))) ?? $path;
    $path = ltrim($path, '/');

    if ($path === '') {
        return '';
    }

    if (str_starts_with($path, 'assets/')) {
        return resolve_internal_image_asset_path($path);
    }

    if (str_starts_with($path, 'images/')) {
        return resolve_internal_image_asset_path('assets/' . $path);
    }

    return resolve_internal_image_asset_path('assets/images/' . $path);
}

function resolve_internal_image_asset_path(string $path): string
{
    $path = ltrim(preg_replace('#/+#', '/', str_replace('\\', '/', trim($path))) ?? $path, '/');

    if ($path === '' || !str_starts_with($path, 'assets/images/')) {
        return $path;
    }

    if (internal_public_asset_exists($path)) {
        return $path;
    }

    $basename = basename($path);
    if ($basename === '' || $basename === '.' || $basename === '..') {
        return $path;
    }

    $indexedPaths = image_asset_index()[$basename] ?? [];

    return count($indexedPaths) === 1 ? $indexedPaths[0] : $path;
}

function internal_public_asset_exists(string $path): bool
{
    if (!defined('ROOT_PATH')) {
        return false;
    }

    $fullPath = ROOT_PATH . '/public/' . ltrim($path, '/');

    return is_file($fullPath);
}

function image_asset_index(): array
{
    static $index = null;

    if (is_array($index)) {
        return $index;
    }

    $index = [];

    if (!defined('ROOT_PATH')) {
        return $index;
    }

    $imagesRoot = ROOT_PATH . '/public/assets/images';
    if (!is_dir($imagesRoot)) {
        return $index;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($imagesRoot, FilesystemIterator::SKIP_DOTS)
    );

    $imagesRoot = str_replace('\\', '/', $imagesRoot);

    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }

        $fullPath = str_replace('\\', '/', $file->getPathname());
        $relativePath = substr($fullPath, strlen($imagesRoot) + 1);
        if ($relativePath === false || $relativePath === '') {
            continue;
        }

        $basename = $file->getBasename();
        $index[$basename] ??= [];
        $index[$basename][] = 'assets/images/' . $relativePath;
    }

    return $index;
}

function image_url(?string $value): string
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    if (preg_match('/^(?:data|blob):/i', $value) === 1 || str_starts_with($value, '//')) {
        return $value;
    }

    $parts = parse_url($value);
    if ($parts !== false) {
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if ($scheme !== '' && !in_array($scheme, ['http', 'https'], true)) {
            return $value;
        }

        if ($scheme !== '' && !is_internal_host((string) ($parts['host'] ?? ''))) {
            return $value;
        }
    }

    $normalized = normalize_image_reference($value);

    return $normalized === '' ? '' : base_url($normalized);
}

function is_internal_host(string $host): bool
{
    $host = strtolower(trim($host));
    if ($host === '') {
        return true;
    }

    $currentHost = strtolower(trim((string) ($_SERVER['HTTP_HOST'] ?? '')));
    if ($currentHost === '') {
        return false;
    }

    $currentHost = preg_replace('/:\d+$/', '', $currentHost) ?? $currentHost;
    $host = preg_replace('/:\d+$/', '', $host) ?? $host;

    return $host === $currentHost;
}

function app_base_path(): string
{
    $configured = trim((string) config('app.base_url', ''));
    if ($configured !== '') {
        return '/' . trim($configured, '/');
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $directory = str_replace('\\', '/', dirname($scriptName));
    $directory = rtrim($directory, '/');

    if ($directory === '' || $directory === '.' || $directory === '/') {
        return '';
    }

    return $directory;
}

function request_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    $basePath = app_base_path();

    if ($basePath !== '' && $path === $basePath) {
        return '/';
    }

    if ($basePath !== '' && str_starts_with($path, $basePath . '/')) {
        $path = substr($path, strlen($basePath));
    }

    $path = rtrim($path, '/');

    return $path === '' ? '/' : $path;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message === null) {
        $value = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    $_SESSION['_flash'][$key] = $message;
    return null;
}

function set_old_input(array $data): void
{
    $_SESSION['_old'] = $data;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function clear_old_input(): void
{
    unset($_SESSION['_old']);
}

function format_price(float|int|string $value): string
{
    return number_format((float) $value, 0, ',', '.') . ' VNĐ';
}

function str_slug(string $value): string
{
    $value = trim(mb_strtolower($value));
    $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    if ($transliterated !== false) {
        $value = $transliterated;
    }

    $value = preg_replace('/[^a-z0-9]+/i', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? strtolower($value) : 'item';
}

function current_user(): ?array
{
    return Auth::user();
}

function is_logged_in(): bool
{
    return Auth::check();
}

function is_admin(): bool
{
    return Auth::isAdmin();
}
