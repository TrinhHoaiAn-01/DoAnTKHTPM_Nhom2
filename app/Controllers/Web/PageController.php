<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CatalogService;

class PageController extends Controller
{
    public function about(Request $request, array $params = []): void
    {
        $page = (new CatalogService())->pageBySlug('gioi-thieu');

        if ($page === null) {
            http_response_code(404);
            $this->view('pages.not-found', ['message' => 'Không tìm thấy nội dung giới thiệu.']);
            return;
        }

        $this->view('pages.show', ['page' => $page]);
    }
}
