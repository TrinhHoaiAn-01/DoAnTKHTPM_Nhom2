<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CatalogService;

class PageApiController extends Controller
{
    public function show(Request $request, array $params = []): void
    {
        $page = (new CatalogService())->pageBySlug($params['slug']);
        if ($page === null) {
            $this->json([
                'success' => false,
                'message' => 'Không tìm thấy nội dung.',
            ], 404);
            return;
        }

        $this->json(['success' => true, 'data' => $page]);
    }
}
