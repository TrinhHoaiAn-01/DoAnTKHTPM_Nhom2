<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CatalogService;

class ProductApiController extends Controller
{
    public function categories(Request $request, array $params = []): void
    {
        $this->json([
            'success' => true,
            'data' => (new CatalogService())->categoryData(),
        ]);
    }

    public function index(Request $request, array $params = []): void
    {
        $this->json([
            'success' => true,
            'data' => (new CatalogService())->productListing([
                'keyword' => $request->query('keyword', ''),
                'category' => $request->query('category', ''),
                'sort' => $request->query('sort', 'newest'),
                'page' => $request->query('page', 1),
                'limit' => $request->query('limit', 9),
            ]),
        ]);
    }

    public function show(Request $request, array $params = []): void
    {
        $data = (new CatalogService())->productDetail($params['slug']);
        if ($data === null) {
            $this->json([
                'success' => false,
                'message' => 'Không tìm thấy sản phẩm.',
            ], 404);
            return;
        }

        $this->json(['success' => true, 'data' => $data]);
    }
}
