<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;

class ProfileController extends Controller
{
    public function show(Request $request, array $params = []): void
    {
        $this->view('profile.show', [
            'user' => Auth::user(),
            'errors' => [],
        ]);
    }

    public function update(Request $request, array $params = []): void
    {
        $payload = $request->only(['full_name', 'email', 'phone', 'address', 'password', 'password_confirmation']);
        \set_old_input($payload);

        $result = (new AuthService())->updateProfile((int) Auth::id(), $payload);
        if (!$result['success']) {
            \flash('error', 'Cập nhật hồ sơ thất bại.');
            $this->view('profile.show', [
                'user' => array_merge(Auth::user() ?? [], $payload),
                'errors' => $result['errors'],
            ]);
            return;
        }

        \clear_old_input();
        \flash('success', 'Cập nhật hồ sơ thành công.');
        $this->redirect('/profile');
    }
}
