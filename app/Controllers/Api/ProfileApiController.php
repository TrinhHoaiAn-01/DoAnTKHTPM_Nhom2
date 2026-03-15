<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;

class ProfileApiController extends Controller
{
    public function show(Request $request, array $params = []): void
    {
        $this->json([
            'success' => true,
            'data' => Auth::user(),
        ]);
    }

    public function update(Request $request, array $params = []): void
    {
        $result = (new AuthService())->updateProfile((int) Auth::id(), $request->all());
        $this->json($result, $result['success'] ? 200 : 422);
    }
}
