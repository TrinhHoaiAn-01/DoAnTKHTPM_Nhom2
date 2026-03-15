<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CatalogService;

class ProductController extends Controller
{
    public function categories(Request $request, array $params = []): void
    {
        $this->view('product.categories', [
            'categories' => (new CatalogService())->categoryData(),
        ]);
    }

    public function index(Request $request, array $params = []): void
    {
        $data = (new CatalogService())->productListing([
            'keyword' => $request->query('keyword', ''),
            'category' => $request->query('category', ''),
            'sort' => $request->query('sort', 'newest'),
            'page' => $request->query('page', 1),
        ]);

        $this->view('product.index', $data);
    }

    public function show(Request $request, array $params = []): void
    {
        $data = (new CatalogService())->productDetail($params['slug']);

        if ($data === null) {
            http_response_code(404);
            $this->view('pages.not-found', ['message' => 'Không tìm thấy sản phẩm.']);
            return;
        }

        $this->view('product.show', $data);
    }
}
