<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\ContactService;

class ContactApiController extends Controller
{
    public function submit(Request $request, array $params = []): void
    {
        $result = (new ContactService())->submit($request->all());
        $this->json($result, $result['success'] ? 201 : 422);
    }
}
