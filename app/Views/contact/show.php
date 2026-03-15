<?php
$contactParagraphs = array_filter(array_map('trim', preg_split('/\R{2,}/u', (string) ($page['content'] ?? '')) ?: []));
?>

<section class="page-hero panel blue-glow">
    <span class="eyebrow">Trang liên hệ</span>
    <h1><?= e($page['title'] ?? 'Liên hệ') ?></h1>
    <p><?= e($page['excerpt'] ?? 'Kênh tiếp nhận góp ý và hỗ trợ khách hàng.') ?></p>
</section>

<section class="contact-shell">
    <div class="panel contact-info">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Thông tin liên hệ</span>
                <h2>Kết nối với siêu thị</h2>
            </div>
        </div>
        <?php foreach ($contactParagraphs as $paragraph): ?>
            <p><?= nl2br(e(trim($paragraph))) ?></p>
        <?php endforeach; ?>

        <!-- <div class="feature-strip vertical">
            <article class="feature-tile soft">
                <h3>Phản hồi đã lưu DB</h3>
                <p>Dữ liệu form liên hệ được ghi trực tiếp vào `contact_messages` để thuận tiện demo và kiểm thử.</p>
            </article>
            <article class="feature-tile soft">
                <h3>API tương ứng</h3>
                <p>Khi cần frontend mới, có thể gửi trực tiếp tới `POST /api/contact`.</p>
            </article>
        </div> -->
    </div>

    <div class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Biểu mẫu</span>
                <h2>Gửi liên hệ</h2>
            </div>
        </div>
        <form method="post" action="<?= e(base_url('lien-he')) ?>" class="form-grid">
            <label>Họ tên</label>
            <input type="text" name="full_name" value="<?= e(old('full_name')) ?>" required>
            <?php if (!empty($errors['full_name'])): ?><small class="error-text"><?= e($errors['full_name']) ?></small><?php endif; ?>

            <label>Email</label>
            <input type="email" name="email" value="<?= e(old('email')) ?>" required>
            <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']) ?></small><?php endif; ?>

            <label>Số điện thoại</label>
            <input type="text" name="phone" value="<?= e(old('phone')) ?>">

            <label>Tiêu đề</label>
            <input type="text" name="subject" value="<?= e(old('subject')) ?>" required>
            <?php if (!empty($errors['subject'])): ?><small class="error-text"><?= e($errors['subject']) ?></small><?php endif; ?>

            <label>Nội dung</label>
            <textarea name="message" rows="7" required><?= e(old('message')) ?></textarea>
            <?php if (!empty($errors['message'])): ?><small class="error-text"><?= e($errors['message']) ?></small><?php endif; ?>

            <button type="submit" class="btn btn-primary">Gửi liên hệ</button>
        </form>
    </div>
</section>
