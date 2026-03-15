<?php
$banners = is_array($banners ?? null) ? $banners : [];
$featuredCategories = is_array($featuredCategories ?? null) ? $featuredCategories : [];
$featuredProducts = is_array($featuredProducts ?? null) ? $featuredProducts : [];
$latestProducts = is_array($latestProducts ?? null) ? $latestProducts : [];
$heroBanner = $banners[0] ?? null;
$subBanners = array_slice($banners, 1, 2);
$highlights = [
    ['label' => 'Danh mục nổi bật', 'value' => count($featuredCategories)],
    ['label' => 'Sản phẩm nổi bật', 'value' => count($featuredProducts)],
];
?>

<section class="hero-shell">
    <div class="hero-copy panel">
        <!-- <span class="eyebrow">Sprint 1 • Theme xanh dương</span> -->
        <h1>Nền tảng mua sắm siêu thị trực tuyến rõ ràng, nhanh và sẵn sàng mở rộng.</h1>
        <!-- <p>Layout bám theo SRS: header có tìm kiếm, banner lớn ở trang chủ, khối danh mục nổi bật, card sản phẩm và luồng tài khoản cơ bản.</p> -->
        <div class="cta-row">
            <a class="btn btn-primary" href="<?= e(base_url('products')) ?>">Khám phá sản phẩm</a>
            <a class="btn btn-secondary" href="<?= e(base_url('categories')) ?>">Xem danh mục</a>
        </div>
        <div class="stats-row">
            <?php foreach ($highlights as $item): ?>
                <article class="stat-tile">
                    <strong><?= e((string) $item['value']) ?></strong>
                    <span><?= e($item['label']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="hero-visual">
        <?php if ($heroBanner !== null): ?>
            <article class="banner-primary panel">
                <?php if (!empty($heroBanner['image_url'])): ?>
                    <img src="<?= e($heroBanner['image_url']) ?>" alt="<?= e($heroBanner['title']) ?>">
                <?php endif; ?>
                <div class="banner-overlay">
                    <span class="eyebrow">Khuyến mãi nổi bật</span>
                    <h2><?= e($heroBanner['title']) ?></h2>
                    <p><?= e($heroBanner['subtitle']) ?></p>
                    <a class="btn btn-light" href="<?= e($heroBanner['link_url'] ?: base_url('products')) ?>">Mở ưu đãi</a>
                </div>
            </article>
        <?php endif; ?>

        <?php if ($subBanners !== []): ?>
            <div class="banner-stack">
                <?php foreach ($subBanners as $banner): ?>
                    <article class="mini-banner panel">
                        <h3><?= e($banner['title']) ?></h3>
                        <p><?= e($banner['subtitle']) ?></p>
                        <a href="<?= e($banner['link_url'] ?: base_url('products')) ?>">Xem ngay</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section-block">
    <div class="section-head">
        <div>
            <span class="eyebrow">Trang chủ</span>
            <h2>Danh mục nổi bật</h2>
        </div>
        <a href="<?= e(base_url('categories')) ?>">Xem tất cả</a>
    </div>

    <div class="category-grid">
        <?php foreach ($featuredCategories as $category): ?>
            <article class="category-card panel">
                <div class="card-media">
                    <?php if (!empty($category['image_url'])): ?>
                        <img src="<?= e($category['image_url']) ?>" alt="<?= e($category['name']) ?>">
                    <?php else: ?>
                        <div class="media-placeholder"><?= e($category['name']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <span class="pill">Danh mục</span>
                    <h3><?= e($category['name']) ?></h3>
                    <p><?= e($category['description']) ?></p>
                    <a class="text-link" href="<?= e(base_url('products?category=' . urlencode($category['slug']))) ?>">Duyệt sản phẩm</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-block alt-surface">
    <div class="section-head">
        <div>
            <span class="eyebrow">Bán chạy</span>
            <h2>Sản phẩm nổi bật</h2>
        </div>
        <a href="<?= e(base_url('products')) ?>">Danh sách sản phẩm</a>
    </div>

    <div class="product-grid">
        <?php foreach ($featuredProducts as $product): ?>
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
                    <h3><a href="<?= e(base_url('products/' . $product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
                    <p><?= e($product['short_description']) ?></p>
                    <div class="price-row">
                        <strong><?= e(format_price($product['price'])) ?></strong>
                        <span><?= e(format_price($product['original_price'])) ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- <section class="section-block">
    <div class="feature-strip">
        <article class="feature-tile panel">
            <h3>Tìm kiếm nhanh</h3>
            <p>Header giữ ô tìm kiếm trung tâm theo đúng mô tả SRS để đi thẳng vào danh sách sản phẩm.</p>
        </article>
        <article class="feature-tile panel">
            <h3>Tài khoản cơ bản</h3>
            <p>Luồng đăng ký, đăng nhập và hồ sơ cá nhân đã được đưa lên giao diện sẵn sàng cho Sprint 1.</p>
        </article>
        <article class="feature-tile panel">
            <h3>API song song</h3>
            <p>Frontend hiện tại chỉ là lớp trình bày. Dữ liệu vẫn có thể lấy lại qua `/api/...` mà không đổi nghiệp vụ.</p>
        </article>
    </div>
</section> -->

<section class="section-block">
    <div class="section-head">
        <div>
            <span class="eyebrow">Mới cập nhật</span>
            <h2>Sản phẩm mới lên kệ</h2>
        </div>
    </div>

    <div class="product-grid compact">
        <?php foreach ($latestProducts as $product): ?>
            <article class="product-card panel compact-card">
                <div class="card-body">
                    <span class="pill"><?= e($product['category_name']) ?></span>
                    <h3><a href="<?= e(base_url('products/' . $product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
                    <div class="price-row">
                        <strong><?= e(format_price($product['price'])) ?></strong>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
