<?php

declare(strict_types=1);

namespace App\Controllers\Web\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AdminCatalogService;

class AdminProductController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $data = (new AdminCatalogService())->productIndexData([
            'keyword' => $request->query('keyword', ''),
            'category_id' => $request->query('category_id', 0),
            'page' => $request->query('page', 1),
        ]);

        $this->view('admin.products.index', $data, 'layouts.admin');
    }

    public function create(Request $request, array $params = []): void
    {
        $data = (new AdminCatalogService())->productFormData();
        $data['mode'] = 'create';
        $this->view('admin.products.form', $data, 'layouts.admin');
    }

    public function store(Request $request, array $params = []): void
    {
        $service = new AdminCatalogService();
        $result = $service->saveProduct($request->all());

        if (!$result['success']) {
            $data = $service->productFormData();
            $data['mode'] = 'create';
            $data['errors'] = $result['errors'];
            $data['form'] = $result['form'];
            $data['gallery_images'] = $result['gallery_images'];
            $this->view('admin.products.form', $data, 'layouts.admin');
            return;
        }

        \flash('success', 'Đã tạo sản phẩm mới.');
        $this->redirect('/admin/products');
    }

    public function edit(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $data = (new AdminCatalogService())->productFormData($id);

        if ($data['product'] === null) {
            \flash('error', 'Không tìm thấy sản phẩm.');
            $this->redirect('/admin/products');
        }

        $data['mode'] = 'edit';
        $this->view('admin.products.form', $data, 'layouts.admin');
    }

    public function update(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $service = new AdminCatalogService();
        $result = $service->saveProduct($request->all(), $id);

        if (!$result['success']) {
            $data = $service->productFormData($id);
            $data['mode'] = 'edit';
            $data['errors'] = $result['errors'];
            $data['form'] = $result['form'];
            $data['gallery_images'] = $result['gallery_images'];
            $this->view('admin.products.form', $data, 'layouts.admin');
            return;
        }

        \flash('success', 'Đã cập nhật sản phẩm.');
        $this->redirect('/admin/products');
    }

    public function delete(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $result = (new AdminCatalogService())->deleteProduct($id);

        \flash($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('/admin/products');
    }
}
