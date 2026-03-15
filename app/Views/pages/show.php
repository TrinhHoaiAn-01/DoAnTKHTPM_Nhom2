<?php
$paragraphs = array_filter(array_map('trim', preg_split('/\R{2,}/u', (string) $page['content']) ?: []));
?>

<section class="page-hero panel blue-glow">
    <span class="eyebrow">Trang thông tin</span>
    <h1><?= e($page['title']) ?></h1>
    <?php if (!empty($page['excerpt'])): ?>
        <p><?= e($page['excerpt']) ?></p>
    <?php endif; ?>
</section>

<section class="content-grid">
    <article class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Nội dung</span>
                <h2>Tổng quan dự án</h2>
            </div>
        </div>
        <?php foreach ($paragraphs as $paragraph): ?>
            <p><?= nl2br(e(trim($paragraph))) ?></p>
        <?php endforeach; ?>
    </article>

    <aside class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Điểm nhấn Sprint 1</span>
                <h2>Trọng tâm hiện tại</h2>
            </div>
        </div>
        <div class="feature-strip vertical">
            <article class="feature-tile soft">
                <h3>Trang chủ và danh mục</h3>
                <p>Header, banner, lưới danh mục và card sản phẩm đã được dựng theo hướng của prototype trong SRS.</p>
            </article>
            <article class="feature-tile soft">
                <h3>Tài khoản cơ bản</h3>
                <p>Đăng ký, đăng nhập và hồ sơ người dùng được ưu tiên xong trước khi làm giỏ hàng hoặc đặt hàng.</p>
            </article>
            <!-- <article class="feature-tile soft">
                <h3>MVC + API</h3>
                <p>Giao diện mới chỉ là lớp trình bày; controller và service vẫn dùng được cho cả route web lẫn API.</p>
            </article> -->
        </div>
    </aside>
</section>
