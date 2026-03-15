<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ContactMessage;
use App\Models\Page;

class ContactService
{
    public function pageData(): array
    {
        return [
            'page' => (new Page())->findBySlug('lien-he'),
        ];
    }

    public function submit(array $data): array
    {
        $fullName = trim((string) ($data['full_name'] ?? ''));
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $phone = trim((string) ($data['phone'] ?? ''));
        $subject = trim((string) ($data['subject'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        $errors = [];

        if ($fullName === '') {
            $errors['full_name'] = 'Vui lòng nhập họ tên.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }

        if ($subject === '') {
            $errors['subject'] = 'Vui lòng nhập tiêu đề.';
        }

        if ($message === '') {
            $errors['message'] = 'Vui lòng nhập nội dung liên hệ.';
        }

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        $messageId = (new ContactMessage())->create([
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
        ]);

        return [
            'success' => true,
            'message_id' => $messageId,
        ];
    }
}
