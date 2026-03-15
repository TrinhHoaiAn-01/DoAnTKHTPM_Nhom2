<section class="page-hero panel blue-glow compact-hero">
    <span class="eyebrow">Hồ sơ người dùng</span>
    <h1>Quản lý tài khoản</h1>
    <!-- <p>Cập nhật thông tin cá nhân cơ bản để chuẩn bị cho các luồng đặt hàng ở sprint sau.</p> -->
</section>

<section class="profile-shell">
    <aside class="panel profile-summary">
        <span class="pill"><?= e($user['role_name'] ?? '') ?></span>
        <h2><?= e($user['full_name'] ?? '') ?></h2>
        <p><?= e($user['email'] ?? '') ?></p>
        <ul class="info-list">
            <li><strong>Số điện thoại:</strong> <?= e($user['phone'] ?? 'Chưa cập nhật') ?></li>
            <li><strong>Địa chỉ:</strong> <?= e($user['address'] ?? 'Chưa cập nhật') ?></li>
            <li><strong>Trạng thái:</strong> <?= e($user['status'] ?? '') ?></li>
        </ul>
    </aside>

    <div class="panel">
        <div class="section-head compact">
            <div>
                <span class="eyebrow">Biểu mẫu cập nhật</span>
                <h2>Thông tin cá nhân</h2>
            </div>
        </div>
        <form method="post" action="<?= e(base_url('profile')) ?>" class="form-grid two-col">
            <div>
                <label>Họ tên</label>
                <input type="text" name="full_name" value="<?= e(old('full_name', $user['full_name'] ?? '')) ?>" required>
                <?php if (!empty($errors['full_name'])): ?><small class="error-text"><?= e($errors['full_name']) ?></small><?php endif; ?>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= e(old('email', $user['email'] ?? '')) ?>" readonly>
                <?php if (!empty($errors['email'])): ?><small class="error-text"><?= e($errors['email']) ?></small><?php endif; ?>
            </div>

            <div>
                <label>Số điện thoại</label>
                <input type="text" name="phone" value="<?= e(old('phone', $user['phone'] ?? '')) ?>">
            </div>

            <div>
                <label>Địa chỉ</label>
                <input type="text" name="address" value="<?= e(old('address', $user['address'] ?? '')) ?>">
            </div>

            <div>
                <label>Mật khẩu mới</label>
                <input type="password" name="password">
                <?php if (!empty($errors['password'])): ?><small class="error-text"><?= e($errors['password']) ?></small><?php endif; ?>
            </div>

            <div>
                <label>Xác nhận mật khẩu mới</label>
                <input type="password" name="password_confirmation">
                <?php if (!empty($errors['password_confirmation'])): ?><small class="error-text"><?= e($errors['password_confirmation']) ?></small><?php endif; ?>
            </div>

            <div class="form-span-full">
                <button type="submit" class="btn btn-primary">Cập nhật hồ sơ</button>
            </div>
        </form>
    </div>
</section>
