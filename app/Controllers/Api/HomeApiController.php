<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CatalogService;

class HomeApiController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $this->json([
            'success' => true,
            'data' => (new CatalogService())->homeData(),
        ]);
    }
}
