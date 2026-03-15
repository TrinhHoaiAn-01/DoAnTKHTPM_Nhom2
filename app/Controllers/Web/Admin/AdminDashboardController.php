<?php

declare(strict_types=1);

namespace App\Controllers\Web\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AdminCatalogService;

class AdminDashboardController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $this->view('admin.dashboard', (new AdminCatalogService())->dashboardData(), 'layouts.admin');
    }
}
