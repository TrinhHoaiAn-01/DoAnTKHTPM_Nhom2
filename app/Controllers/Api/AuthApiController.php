<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;

class AuthApiController extends Controller
{
    public function register(Request $request, array $params = []): void
    {
        $result = (new AuthService())->register($request->all());
        $this->json($result, $result['success'] ? 201 : 422);
    }

    public function login(Request $request, array $params = []): void
    {
        $result = (new AuthService())->login($request->all());
        $this->json($result, $result['success'] ? 200 : 422);
    }

    public function logout(Request $request, array $params = []): void
    {
        Auth::logout();
        $this->json([
            'success' => true,
            'message' => 'Đăng xuất thành công.',
        ]);
    }
}
