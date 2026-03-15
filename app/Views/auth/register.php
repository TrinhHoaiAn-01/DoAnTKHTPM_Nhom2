<section class="auth-shell">
    <div class="auth-aside panel blue-glow">
        <span class="eyebrow">Đăng ký</span>
        <h1>Tạo tài khoản khách hàng để lưu thông tin cá nhân.</h1>
        <!-- <div class="feature-strip vertical">
            <article class="feature-tile soft">
                <h3>Xác thực cơ bản</h3>
                <p>Kiểm tra email trùng và xác nhận mật khẩu ngay ở tầng nghiệp vụ.</p>
            </article>
            <article class="feature-tile soft">
                <h3>Sẵn sàng mở rộng</h3>
                <p>Dữ liệu đăng ký có thể dùng lại cho checkout và lịch sử đơn ở Sprint tiếp theo.</p>
            </article>
        </div> -->
    </div>

    <div class="auth-form panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Đăng ký</span>
                <h2>Tạo tài khoản mới</h2>
            </div>
        </div>
        <form method="post" action="<?= e(base_url('register')) ?>" class="form-grid two-col">
            <div>
                <label>Họ tên</label>
                <input type="text" name="full_name" value="<?= e(old('full_name')) ?>" required>
                <?php if (!empty($errors['full_name'])): ?><small class="error-text"><?= e($errors['full_name']) ?></small><?php endif; ?>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= e(old('email')) ?>" required>
                <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']) ?></small><?php endif; ?>
            </div>

            <div>
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="<?= e(old('phone')) ?>">
            </div>

            <div>
                <label>Địa chỉ</label>
                <input type="text" name="address" value="<?= e(old('address')) ?>">
            </div>

            <div>
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
                <?php if (!empty($errors['password'])): ?><small class="error-text"><?= e($errors['password']) ?></small><?php endif; ?>
            </div>

            <div>
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required>
                <?php if (!empty($errors['password_confirmation'])): ?><small class="error-text"><?= e($errors['password_confirmation']) ?></small><?php endif; ?>
            </div>

            <div class="form-span-full">
                <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
            </div>
        </form>
        <p class="helper-text">Đã có tài khoản? <a href="<?= e(base_url('login')) ?>">Đăng nhập ngay</a></p>
    </div>
</section>
