<?php
$currentPath = request_path();
$searchKeyword = $_GET['keyword'] ?? '';
$user = current_user();
$isActive = static function (string $path) use ($currentPath): bool {
    if ($path === '/') {
        return $currentPath === '/';
    }

    return $currentPath === $path || str_starts_with($currentPath, $path . '/');
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/app.css')) ?>">
</head>
<body>
    <!-- <div class="topbar">
        <div class="container topbar-inner">
            <span>Mua sắm nhanh, dữ liệu rõ ràng, sẵn sàng public API cho frontend.</span>
            <span>Hotline demo: 1900 1234</span>
        </div>
    </div> -->

    <header class="site-header">
        <div class="container header-main">
            <a class="brand" href="<?= e(base_url()) ?>">
                <span class="brand-badge">S</span>
                <span class="brand-copy">
                    <strong>SSM Mart</strong>
                    <small>Website quản lý bán hàng siêu thị</small>
                </span>
            </a>

            <form class="header-search" method="get" action="<?= e(base_url('products')) ?>">
                <input type="text" name="keyword" placeholder="Tìm sữa, trái cây, đồ khô..." value="<?= e((string) $searchKeyword) ?>">
                <button type="submit">Tìm kiếm</button>
            </form>

            <div class="header-actions">
                <span class="action-pill is-muted">Giỏ hàng</span>
                <?php if ($user !== null): ?>
                    <a class="action-pill" href="<?= e(base_url('profile')) ?>">
                        <?= e($user['full_name']) ?>
                    </a>
                    <form method="post" action="<?= e(base_url('logout')) ?>" class="inline-form">
                        <button type="submit" class="btn btn-secondary btn-small">Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a class="action-pill" href="<?= e(base_url('login')) ?>">Đăng nhập</a>
                    <a class="btn btn-primary btn-small" href="<?= e(base_url('register')) ?>">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="nav-shell">
            <nav class="container site-nav">
                <a class="<?= $isActive('/') ? 'active' : '' ?>" href="<?= e(base_url()) ?>">Trang chủ</a>
                <a class="<?= $isActive('/categories') ? 'active' : '' ?>" href="<?= e(base_url('categories')) ?>">Danh mục</a>
                <a class="<?= $isActive('/products') ? 'active' : '' ?>" href="<?= e(base_url('products')) ?>">Sản phẩm</a>
                <a class="<?= $isActive('/gioi-thieu') ? 'active' : '' ?>" href="<?= e(base_url('gioi-thieu')) ?>">Giới thiệu</a>
                <a class="<?= $isActive('/lien-he') ? 'active' : '' ?>" href="<?= e(base_url('lien-he')) ?>">Liên hệ</a>
                <?php if ($user !== null): ?>
                    <a class="<?= $isActive('/profile') ? 'active' : '' ?>" href="<?= e(base_url('profile')) ?>">Tài khoản</a>
                <?php endif; ?>
                <?php if (is_admin()): ?>
                    <a class="<?= $isActive('/admin') ? 'active' : '' ?>" href="<?= e(base_url('admin')) ?>">Quản trị</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container page-content">
        <?php if ($success = flash('success')): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error = flash('error')): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <section>
                <h3>SSM Mart</h3>
                <p>Siêu thị trực tuyến cho nhu cầu hàng ngày: đặt nhanh, giao linh hoạt, quản lý đơn và ưu đãi trên một trải nghiệm thống nhất.</p>
            </section>
            <section>
                <h3>Điều hướng</h3>
                <a href="<?= e(base_url('products')) ?>">Danh sách sản phẩm</a>
                <a href="<?= e(base_url('categories')) ?>">Danh mục</a>
                <a href="<?= e(base_url('gioi-thieu')) ?>">Giới thiệu</a>
            </section>
            <section>
                <h3>Hỗ trợ</h3>
                <span>Email: support@ssm.com</span>
                <span>Hotline: 1900 1234</span>
            </section>
        </div>
    </footer>
</body>
</html>
