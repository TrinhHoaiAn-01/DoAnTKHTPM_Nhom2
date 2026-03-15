<section class="page-hero panel blue-glow">
    <span class="eyebrow">Danh mục</span>
    <h1>Danh mục sản phẩm</h1>
    <p>Lưới danh mục ưu tiên khả năng quét nhanh, từ đó đẩy người dùng sang trang danh sách sản phẩm có lọc sẵn.</p>
</section>

<section class="category-grid">
    <?php foreach ($categories as $category): ?>
        <article class="category-card panel">
            <div class="card-media">
                <?php if (!empty($category['image_url'])): ?>
                    <img src="<?= e($category['image_url']) ?>" alt="<?= e($category['name']) ?>">
                <?php else: ?>
                    <div class="media-placeholder"><?= e($category['name']) ?></div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="product-meta">
                    <span class="pill">Danh mục</span>
                    <span class="stock-tag"><?= (int) $category['product_count'] ?> sản phẩm</span>
                </div>
                <h2><?= e($category['name']) ?></h2>
                <p><?= e($category['description']) ?></p>
                <a class="btn btn-secondary" href="<?= e(base_url('products?category=' . urlencode($category['slug']))) ?>">Duyệt danh mục</a>
            </div>
        </article>
    <?php endforeach; ?>
</section>
