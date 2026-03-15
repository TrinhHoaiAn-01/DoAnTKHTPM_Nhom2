<?php
$currentPath = request_path();
$user = current_user();
$isActive = static function (string $path) use ($currentPath): bool {
    return $currentPath === $path || str_starts_with($currentPath, $path . '/');
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app.name')) ?> - Quản trị</title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/app.css')) ?>">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="<?= e(base_url('admin')) ?>">
                <span class="brand-badge">A</span>
                <span>
                    <strong>Quản trị SSM</strong>
                    <small><?= e($user['full_name'] ?? 'Admin') ?></small>
                </span>
            </a>

            <nav class="admin-nav">
                <a class="<?= $isActive('/admin') && !$isActive('/admin/categories') && !$isActive('/admin/products') ? 'active' : '' ?>" href="<?= e(base_url('admin')) ?>">Tổng quan</a>
                <a class="<?= $isActive('/admin/categories') ? 'active' : '' ?>" href="<?= e(base_url('admin/categories')) ?>">Danh mục</a>
                <a class="<?= $isActive('/admin/products') ? 'active' : '' ?>" href="<?= e(base_url('admin/products')) ?>">Sản phẩm</a>
                <a href="<?= e(base_url()) ?>">Xem website</a>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-header">
                <div>
                    <span class="eyebrow">Admin panel</span>
                    <h1>Khu vực quản trị</h1>
                </div>
                <form method="post" action="<?= e(base_url('logout')) ?>" class="inline-form">
                    <button type="submit" class="btn btn-secondary btn-small">Đăng xuất</button>
                </form>
            </header>

            <?php if ($success = flash('success')): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>

            <?php if ($error = flash('error')): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
</body>
</html>
