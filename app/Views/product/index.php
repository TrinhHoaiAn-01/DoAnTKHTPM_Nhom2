<?php
$items = $results['items'];
$pagination = $results['pagination'];
?>

<section class="page-hero panel blue-glow">
    <span class="eyebrow">Danh sách sản phẩm</span>
    <h1>Khám phá sản phẩm</h1>
    <p>Bố cục theo SRS: bộ lọc ở cột trái, danh sách sản phẩm ở cột phải, có sắp xếp và phân trang.</p>
</section>

<section class="catalog-shell">
    <aside class="filter-panel panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Bộ lọc</span>
                <h2>Tìm kiếm nhanh</h2>
            </div>
        </div>

        <form method="get">
            <label>Từ khóa</label>
            <input type="text" name="keyword" placeholder="Tên sản phẩm hoặc SKU" value="<?= e($filters['keyword']) ?>">

            <label>Danh mục</label>
            <select name="category">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['slug']) ?>" <?= $filters['category'] === $category['slug'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Sắp xếp</label>
            <select name="sort">
                <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Tên A-Z</option>
            </select>

            <button type="submit" class="btn btn-primary">Áp dụng</button>
        </form>
    </aside>

    <div class="catalog-main">
        <div class="catalog-toolbar panel">
            <div>
                <strong><?= (int) $pagination['total'] ?></strong>
                <span>sản phẩm phù hợp</span>
            </div>
            <div class="toolbar-tags">
                <?php if ($filters['category'] !== ''): ?>
                    <span class="pill">Danh mục: <?= e($filters['category']) ?></span>
                <?php endif; ?>
                <?php if ($filters['keyword'] !== ''): ?>
                    <span class="pill">Từ khóa: <?= e($filters['keyword']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="product-grid">
            <?php foreach ($items as $product): ?>
                <article class="product-card panel">
                    <div class="card-media">
                        <?php if (!empty($product['image_url'])): ?>
                            <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                        <?php else: ?>
                            <div class="media-placeholder"><?= e($product['name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div class="product-meta">
                            <span class="pill"><?= e($product['category_name']) ?></span>
                            <span class="stock-tag"><?= (int) $product['stock'] > 0 ? 'Còn hàng' : 'Hết hàng' ?></span>
                        </div>
                        <h2><a href="<?= e(base_url('products/' . $product['slug'])) ?>"><?= e($product['name']) ?></a></h2>
                        <p><?= e($product['short_description']) ?></p>
                        <div class="price-row">
                            <strong><?= e(format_price($product['price'])) ?></strong>
                            <span><?= e(format_price($product['original_price'])) ?></span>
                        </div>
                        <div class="card-actions">
                            <a class="btn btn-secondary" href="<?= e(base_url('products/' . $product['slug'])) ?>">Xem chi tiết</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($items === []): ?>
            <div class="panel empty-state">
                <h3>Không có sản phẩm phù hợp</h3>
                <p>Hãy thử đổi từ khóa hoặc bỏ bớt điều kiện lọc.</p>
            </div>
        <?php endif; ?>

        <div class="pagination">
            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                <?php
                $query = http_build_query([
                    'keyword' => $filters['keyword'],
                    'category' => $filters['category'],
                    'sort' => $filters['sort'],
                    'page' => $i,
                ]);
                ?>
                <a class="<?= $i === $pagination['page'] ? 'active' : '' ?>" href="<?= e(base_url('products?' . $query)) ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</section>
