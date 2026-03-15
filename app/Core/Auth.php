<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['auth']['user_id']);
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['auth']['user_id'] : null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        $user = (new User())->findById(self::id());
        if ($user === null) {
            self::logout();
        }

        return $user;
    }

    public static function isAdmin(): bool
    {
        return self::check() && (($_SESSION['auth']['role_name'] ?? '') === 'admin');
    }

    public static function login(array $user): void
    {
        $_SESSION['auth'] = [
            'user_id' => (int) $user['id'],
            'role_id' => (int) $user['role_id'],
            'role_name' => $user['role_name'] ?? 'customer',
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['auth']);
    }

    public static function ensureAuthenticated(Request $request): bool
    {
        if (self::check()) {
            return true;
        }

        if ($request->expectsJson()) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để tiếp tục.',
            ], JSON_UNESCAPED_UNICODE);
            return false;
        }

        \flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        \redirect('/login');
    }

    public static function ensureGuest(Request $request): bool
    {
        if (!self::check()) {
            return true;
        }

        if ($request->expectsJson()) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Bạn đã đăng nhập.',
            ], JSON_UNESCAPED_UNICODE);
            return false;
        }

        \redirect('/');
    }

    public static function ensureAdmin(Request $request): bool
    {
        if (!self::check()) {
            return self::ensureAuthenticated($request);
        }

        if (self::isAdmin()) {
            return true;
        }

        if ($request->expectsJson()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Bạn không có quyền truy cập khu vực quản trị.',
            ], JSON_UNESCAPED_UNICODE);
            return false;
        }

        \flash('error', 'Bạn không có quyền truy cập khu vực quản trị.');
        \redirect('/');
    }
}
