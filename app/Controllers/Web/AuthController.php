<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function showLogin(Request $request, array $params = []): void
    {
        $this->view('auth.login', ['errors' => []]);
    }

    public function showRegister(Request $request, array $params = []): void
    {
        $this->view('auth.register', ['errors' => []]);
    }

    public function login(Request $request, array $params = []): void
    {
        $payload = $request->only(['email', 'password']);
        \set_old_input($payload);

        $result = (new AuthService())->login($payload);
        if (!$result['success']) {
            \flash('error', 'Đăng nhập thất bại. Vui lòng kiểm tra lại thông tin.');
            $this->view('auth.login', ['errors' => $result['errors']]);
            return;
        }

        \clear_old_input();
        \flash('success', 'Đăng nhập thành công.');
        $this->redirect('/profile');
    }

    public function register(Request $request, array $params = []): void
    {
        $payload = $request->only(['full_name', 'email', 'phone', 'address', 'password', 'password_confirmation']);
        \set_old_input($payload);

        $result = (new AuthService())->register($payload);
        if (!$result['success']) {
            \flash('error', 'Đăng ký thất bại. Vui lòng kiểm tra lại thông tin.');
            $this->view('auth.register', ['errors' => $result['errors']]);
            return;
        }

        \clear_old_input();
        \flash('success', 'Đăng ký thành công. Hệ thống đã đăng nhập cho bạn.');
        $this->redirect('/profile');
    }

    public function logout(Request $request, array $params = []): void
    {
        Auth::logout();
        \flash('success', 'Bạn đã đăng xuất.');
        $this->redirect('/');
    }
}
