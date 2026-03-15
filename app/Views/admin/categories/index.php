<section class="admin-page-head">
    <div>
        <span class="eyebrow">CRUD danh mục</span>
        <h2>Quản lý danh mục</h2>
    </div>
    <a class="btn btn-primary" href="<?= e(base_url('admin/categories/create')) ?>">Thêm danh mục</a>
</section>

<section class="panel">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Slug</th>
                    <th>Thứ tự</th>
                    <th>Nổi bật</th>
                    <th>Hiển thị</th>
                    <th>Sản phẩm</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= e($category['name']) ?></td>
                        <td><?= e($category['slug']) ?></td>
                        <td><?= (int) $category['sort_order'] ?></td>
                        <td><?= (int) $category['is_featured'] === 1 ? 'Có' : 'Không' ?></td>
                        <td><?= (int) $category['is_active'] === 1 ? 'Hiển thị' : 'Ẩn' ?></td>
                        <td><?= (int) $category['product_count'] ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn btn-secondary btn-small" href="<?= e(base_url('admin/categories/' . $category['id'] . '/edit')) ?>">Sửa</a>
                                <form method="post" action="<?= e(base_url('admin/categories/' . $category['id'] . '/delete')) ?>" class="inline-form" onsubmit="return confirm('Xóa danh mục này?');">
                                    <button type="submit" class="btn btn-danger btn-small">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
