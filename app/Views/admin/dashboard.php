<section class="admin-page-head">
    <div>
        <span class="eyebrow">Tổng quan</span>
        <h2>Bảng điều khiển quản trị</h2>
    </div>
</section>

<section class="admin-kpi-grid">
    <article class="admin-kpi-card">
        <span>Danh mục</span>
        <strong><?= (int) $metrics['categories'] ?></strong>
    </article>
    <article class="admin-kpi-card">
        <span>Danh mục nổi bật</span>
        <strong><?= (int) $metrics['featured_categories'] ?></strong>
    </article>
    <article class="admin-kpi-card">
        <span>Sản phẩm</span>
        <strong><?= (int) $metrics['products'] ?></strong>
    </article>
    <article class="admin-kpi-card">
        <span>Tồn kho thấp</span>
        <strong><?= (int) $metrics['low_stock'] ?></strong>
    </article>
</section>

<section class="admin-grid">
    <article class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Đi nhanh</span>
                <h2>Thao tác nhanh</h2>
            </div>
        </div>
        <div class="cta-row">
            <a class="btn btn-primary" href="<?= e(base_url('admin/categories/create')) ?>">Thêm danh mục</a>
            <a class="btn btn-primary" href="<?= e(base_url('admin/products/create')) ?>">Thêm sản phẩm</a>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/products')) ?>">Quản lý sản phẩm</a>
        </div>
    </article>

    <article class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Danh mục gần đây</span>
                <h2>Danh sách nhanh</h2>
            </div>
        </div>
        <div class="admin-list">
            <?php foreach ($categories as $category): ?>
                <div class="admin-list-row">
                    <span><?= e($category['name']) ?></span>
                    <span><?= (int) $category['product_count'] ?> SP</span>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="panel">
    <div class="section-head compact">
        <div>
            <span class="eyebrow">Sản phẩm mới nhất</span>
            <h2>Preview quản trị sản phẩm</h2>
        </div>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentProducts as $product): ?>
                    <tr>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= e(format_price($product['price'])) ?></td>
                        <td><?= (int) $product['stock'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
