<?php
$gallery = $images;
?>

<section class="page-hero panel blue-glow compact-hero">
    <span class="eyebrow">Chi tiết sản phẩm</span>
    <h1><?= e($product['name']) ?></h1>
    <p><?= e($product['short_description']) ?></p>
</section>

<section class="detail-shell">
    <div class="detail-gallery panel">
        <div class="detail-main-image">
            <?php if (!empty($product['image_url'])): ?>
                <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <div class="media-placeholder large"><?= e($product['name']) ?></div>
            <?php endif; ?>
        </div>

        <?php if ($gallery !== []): ?>
            <div class="thumb-grid">
                <?php foreach ($gallery as $image): ?>
                    <div class="thumb-tile">
                        <img src="<?= e($image['image_url']) ?>" alt="<?= e($product['name']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="detail-summary panel">
        <div class="product-meta">
            <span class="pill"><?= e($product['category_name']) ?></span>
            <span class="stock-tag"><?= (int) $product['stock'] > 0 ? 'Còn hàng' : 'Hết hàng' ?></span>
        </div>
        <h2><?= e($product['name']) ?></h2>
        <div class="detail-pricing">
            <strong><?= e(format_price($product['price'])) ?></strong>
            <span><?= e(format_price($product['original_price'])) ?></span>
        </div>
        <p><?= e($product['short_description']) ?></p>

        <ul class="info-list">
            <li><strong>SKU:</strong> <?= e($product['sku']) ?></li>
            <li><strong>Tồn kho:</strong> <?= (int) $product['stock'] ?> sản phẩm</li>
            <li><strong>Danh mục:</strong> <?= e($product['category_name']) ?></li>
        </ul>

        <div class="cta-row">
            <span class="btn btn-primary is-static">Thêm vào giỏ</span>
            <a class="btn btn-secondary" href="<?= e(base_url('products')) ?>">Quay lại danh sách</a>
        </div>
    </div>
</section>

<section class="content-grid">
    <article class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Mô tả</span>
                <h2>Thông tin chi tiết</h2>
            </div>
        </div>
        <p><?= nl2br(e($product['description'])) ?></p>
    </article>

    <aside class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Trạng thái</span>
                <h2>Thông tin nhanh</h2>
            </div>
        </div>
        <ul class="info-list">
            <li><strong>Mã sản phẩm:</strong> <?= e($product['sku']) ?></li>
            <li><strong>Giá hiện tại:</strong> <?= e(format_price($product['price'])) ?></li>
            <li><strong>Giá gốc:</strong> <?= e(format_price($product['original_price'])) ?></li>
            <li><strong>Cập nhật:</strong> <?= e((string) $product['created_at']) ?></li>
        </ul>
    </aside>
</section>

<section class="section-block">
    <div class="section-head">
        <div>
            <span class="eyebrow">Liên quan</span>
            <h2>Sản phẩm cùng danh mục</h2>
        </div>
    </div>
    <div class="product-grid compact">
        <?php foreach ($relatedProducts as $relatedProduct): ?>
            <article class="product-card panel compact-card">
                <div class="card-body">
                    <span class="pill"><?= e($product['category_name']) ?></span>
                    <h3><a href="<?= e(base_url('products/' . $relatedProduct['slug'])) ?>"><?= e($relatedProduct['name']) ?></a></h3>
                    <div class="price-row">
                        <strong><?= e(format_price($relatedProduct['price'])) ?></strong>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
