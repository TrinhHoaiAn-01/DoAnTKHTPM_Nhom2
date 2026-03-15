<section class="auth-shell">
    <div class="auth-aside panel blue-glow">
        <span class="eyebrow">Đăng nhập</span>
        <h1>Đăng nhập để lưu hồ sơ và theo dõi trải nghiệm mua sắm.</h1>
        <ul class="info-list">
            <li><strong>Tài khoản quản trị:</strong> admin@ssm.com / 123456</li>
            <li><strong>Tài khoản khách:</strong> khachhang1@ssm.com / 123456</li>
            <!-- <li><strong>Giai đoạn hiện tại:</strong> Sprint 1, chưa có giỏ hàng và thanh toán.</li> -->
        </ul>
    </div>

    <div class="auth-form panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Đăng nhập</span>
                <h2>Truy cập tài khoản</h2>
            </div>
        </div>
        <form method="post" action="<?= e(base_url('login')) ?>">
            <label>Email</label>
            <input type="email" name="email" value="<?= e(old('email')) ?>" required>
            <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']) ?></small><?php endif; ?>

            <label>Mật khẩu</label>
            <input type="password" name="password" required>
            <?php if (!empty($errors['password'])): ?><small class="error-text"><?= e($errors['password']) ?></small><?php endif; ?>

            <button type="submit" class="btn btn-primary">Đăng nhập</button>
        </form>
        <p class="helper-text">Chưa có tài khoản? <a href="<?= e(base_url('register')) ?>">Tạo tài khoản mới</a></p>
    </div>
</section>
