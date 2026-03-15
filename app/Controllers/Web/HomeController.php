<?php

declare(strict_types=1);

namespace App\Controllers\Web;

use App\Core\Controller;
use App\Core\Request;
use App\Services\CatalogService;

class HomeController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $data = (new CatalogService())->homeData();
        $this->view('home.index', $data);
    }
}
