<?php
$items = $results['items'];
$pagination = $results['pagination'];
?>

<section class="admin-page-head">
    <div>
        <span class="eyebrow">CRUD sản phẩm</span>
        <h2>Quản lý sản phẩm</h2>
    </div>
    <a class="btn btn-primary" href="<?= e(base_url('admin/products/create')) ?>">Thêm sản phẩm</a>
</section>

<section class="panel">
    <form method="get" class="admin-filter-grid">
        <div>
            <label>Từ khóa</label>
            <input type="text" name="keyword" value="<?= e($filters['keyword']) ?>" placeholder="Tên, SKU hoặc slug">
        </div>
        <div>
            <label>Danh mục</label>
            <select name="category_id">
                <option value="0">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-filter-action">
            <button type="submit" class="btn btn-secondary">Lọc</button>
        </div>
    </form>
</section>

<section class="panel">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>SKU</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Nổi bật</th>
                    <th>Hiển thị</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $product): ?>
                    <tr>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e($product['sku']) ?></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= e(format_price($product['price'])) ?></td>
                        <td><?= (int) $product['stock'] ?></td>
                        <td><?= (int) $product['is_featured'] === 1 ? 'Có' : 'Không' ?></td>
                        <td><?= (int) $product['is_active'] === 1 ? 'Hiển thị' : 'Ẩn' ?></td>
                        <td>
                            <div class="table-actions">
                                <a class="btn btn-secondary btn-small" href="<?= e(base_url('admin/products/' . $product['id'] . '/edit')) ?>">Sửa</a>
                                <form method="post" action="<?= e(base_url('admin/products/' . $product['id'] . '/delete')) ?>" class="inline-form" onsubmit="return confirm('Xóa sản phẩm này?');">
                                    <button type="submit" class="btn btn-danger btn-small">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <?php
            $query = http_build_query([
                'keyword' => $filters['keyword'],
                'category_id' => $filters['category_id'],
                'page' => $i,
            ]);
            ?>
            <a class="<?= $i === $pagination['page'] ? 'active' : '' ?>" href="<?= e(base_url('admin/products?' . $query)) ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</section>
