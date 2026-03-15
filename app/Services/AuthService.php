<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Auth;
use App\Models\User;

class AuthService
{
    public function register(array $data): array
    {
        $fullName = trim((string) ($data['full_name'] ?? ''));
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $phone = trim((string) ($data['phone'] ?? ''));
        $address = trim((string) ($data['address'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $passwordConfirmation = (string) ($data['password_confirmation'] ?? '');

        $errors = [];

        if ($fullName === '') {
            $errors['full_name'] = 'Họ tên là bắt buộc.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }

        if (strlen($password) < 6) {
            $errors['password'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Xác nhận mật khẩu không khớp.';
        }

        $userModel = new User();
        if ($email !== '' && $userModel->emailExists($email)) {
            $errors['email'] = 'Email đã tồn tại trong hệ thống.';
        }

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        $userId = $userModel->create([
            'role_id' => (int) \config('auth.default_role_id', 2),
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $this->makePasswordHash($password),
            'phone' => $phone,
            'address' => $address,
            'status' => 'active',
        ]);

        $user = $userModel->findById($userId);
        Auth::login($user);

        return ['success' => true, 'user' => $user];
    }

    public function login(array $data): array
    {
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $password = (string) ($data['password'] ?? '');

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user === null || $user['status'] !== 'active') {
            return [
                'success' => false,
                'errors' => ['email' => 'Thông tin đăng nhập không chính xác.'],
            ];
        }

        if (!$this->verifyPassword($password, $user['password_hash'])) {
            return [
                'success' => false,
                'errors' => ['password' => 'Thông tin đăng nhập không chính xác.'],
            ];
        }

        if (str_starts_with($user['password_hash'], 'sha256$')) {
            $userModel->updatePasswordHash((int) $user['id'], $this->makePasswordHash($password));
        }

        Auth::login($user);

        return ['success' => true, 'user' => $user];
    }

    public function updateProfile(int $userId, array $data): array
    {
        $fullName = trim((string) ($data['full_name'] ?? ''));
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $phone = trim((string) ($data['phone'] ?? ''));
        $address = trim((string) ($data['address'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $passwordConfirmation = (string) ($data['password_confirmation'] ?? '');

        $errors = [];

        if ($fullName === '') {
            $errors['full_name'] = 'Họ tên là bắt buộc.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }

        $userModel = new User();
        $currentUser = $userModel->findById($userId);

        if ($currentUser === null) {
            return ['success' => false, 'errors' => ['general' => 'Không tìm thấy tài khoản.']];
        }

        if ($email !== $currentUser['email']) {
            $errors['email'] = 'Email không được phép thay đổi ở Sprint 1.';
        }

        if ($password !== '' && strlen($password) < 6) {
            $errors['password'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        }

        if ($password !== '' && $password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Xác nhận mật khẩu không khớp.';
        }

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        $userModel->updateProfile($userId, [
            'full_name' => $fullName,
            'phone' => $phone,
            'address' => $address,
        ]);

        if ($password !== '') {
            $userModel->updatePasswordHash($userId, $this->makePasswordHash($password));
        }

        return ['success' => true, 'user' => $userModel->findById($userId)];
    }

    private function verifyPassword(string $plainPassword, string $storedHash): bool
    {
        if (str_starts_with($storedHash, 'sha256$')) {
            $rawHash = substr($storedHash, 7);
            return hash_equals($rawHash, hash('sha256', $plainPassword));
        }

        return password_verify($plainPassword, $storedHash);
    }

    private function makePasswordHash(string $plainPassword): string
    {
        return password_hash($plainPassword, PASSWORD_DEFAULT);
    }
}
