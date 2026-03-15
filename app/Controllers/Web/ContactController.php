<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Core\Controller;
use App\Core\Request;
use App\Services\ContactService;

class ContactController extends Controller
{
    public function show(Request $request, array $params = []): void
    {
        $data = (new ContactService())->pageData();
        $data['errors'] = [];
        $this->view('contact.show', $data);
    }

    public function submit(Request $request, array $params = []): void
    {
        $payload = $request->only(['full_name', 'email', 'phone', 'subject', 'message']);
        \set_old_input($payload);

        $result = (new ContactService())->submit($payload);
        if (!$result['success']) {
            \flash('error', 'Gửi liên hệ thất bại.');
            $data = (new ContactService())->pageData();
            $data['errors'] = $result['errors'];
            $this->view('contact.show', $data);
            return;
        }

        \clear_old_input();
        \flash('success', 'Đã ghi nhận liên hệ của bạn.');
        $this->redirect('/lien-he');
    }
}
