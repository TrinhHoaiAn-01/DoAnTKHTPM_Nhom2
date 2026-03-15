<section class="page-hero panel blue-glow compact-hero">
    <span class="eyebrow">404</span>
    <h1>Không tìm thấy nội dung</h1>
    <p><?= e($message ?? 'Trang hoặc dữ liệu bạn đang tìm hiện không tồn tại.') ?></p>
    <div class="cta-row">
        <a class="btn btn-primary" href="<?= e(base_url()) ?>">Về trang chủ</a>
        <a class="btn btn-secondary" href="<?= e(base_url('products')) ?>">Xem sản phẩm</a>
    </div>
</section>
