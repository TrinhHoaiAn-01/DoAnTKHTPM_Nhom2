<?php

declare(strict_types=1);

namespace App\Controllers\Web\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AdminCatalogService;

class AdminCategoryController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $this->view('admin.categories.index', (new AdminCatalogService())->categoryIndexData(), 'layouts.admin');
    }

    public function create(Request $request, array $params = []): void
    {
        $data = (new AdminCatalogService())->categoryFormData();
        $data['mode'] = 'create';
        $this->view('admin.categories.form', $data, 'layouts.admin');
    }

    public function store(Request $request, array $params = []): void
    {
        $service = new AdminCatalogService();
        $result = $service->saveCategory($request->all());

        if (!$result['success']) {
            $data = $service->categoryFormData();
            $data['mode'] = 'create';
            $data['errors'] = $result['errors'];
            $data['form'] = $result['form'];
            $this->view('admin.categories.form', $data, 'layouts.admin');
            return;
        }

        \flash('success', 'Đã tạo danh mục mới.');
        $this->redirect('/admin/categories');
    }

    public function edit(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $data = (new AdminCatalogService())->categoryFormData($id);

        if ($data['category'] === null) {
            \flash('error', 'Không tìm thấy danh mục.');
            $this->redirect('/admin/categories');
        }

        $data['mode'] = 'edit';
        $this->view('admin.categories.form', $data, 'layouts.admin');
    }

    public function update(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $service = new AdminCatalogService();
        $result = $service->saveCategory($request->all(), $id);

        if (!$result['success']) {
            $data = $service->categoryFormData($id);
            $data['mode'] = 'edit';
            $data['errors'] = $result['errors'];
            $data['form'] = $result['form'];
            $this->view('admin.categories.form', $data, 'layouts.admin');
            return;
        }

        \flash('success', 'Đã cập nhật danh mục.');
        $this->redirect('/admin/categories');
    }

    public function delete(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $result = (new AdminCatalogService())->deleteCategory($id);

        \flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('/admin/categories');
    }
}
