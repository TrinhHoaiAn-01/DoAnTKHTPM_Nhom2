<?php
$isEdit = ($mode ?? 'create') === 'edit';
$title = $isEdit ? 'Cập nhật danh mục' : 'Thêm danh mục';
$action = $isEdit
    ? base_url('admin/categories/' . $category['id'] . '/edit')
    : base_url('admin/categories/create');
?>

<section class="admin-page-head">
    <div>
        <span class="eyebrow">CRUD danh mục</span>
        <h2><?= e($title) ?></h2>
    </div>
    <a class="btn btn-secondary" href="<?= e(base_url('admin/categories')) ?>">Quay lại</a>
</section>

<section class="panel">
    <form method="post" action="<?= e($action) ?>" class="form-grid two-col">
        <div>
            <label>Tên danh mục</label>
            <input type="text" name="name" value="<?= e((string) ($form['name'] ?? '')) ?>" required>
            <?php if (!empty($errors['name'])): ?><small class="error-text"><?= e($errors['name']) ?></small><?php endif; ?>
        </div>

        <div>
            <label>Slug</label>
            <input type="text" name="slug" value="<?= e((string) ($form['slug'] ?? '')) ?>" placeholder="de-trong-de-tu-dong-sinh">
            <?php if (!empty($errors['slug'])): ?><small class="error-text"><?= e($errors['slug']) ?></small><?php endif; ?>
        </div>

        <div class="form-span-full">
            <label>Mô tả</label>
            <textarea name="description" rows="5"><?= e((string) ($form['description'] ?? '')) ?></textarea>
        </div>

        <div>
            <label>Ảnh đại diện URL</label>
            <input type="text" name="image_url" value="<?= e((string) ($form['image_url'] ?? '')) ?>">
        </div>

        <div>
            <label>Thứ tự hiển thị</label>
            <input type="number" name="sort_order" value="<?= e((string) ($form['sort_order'] ?? 0)) ?>" min="0">
        </div>

        <div class="admin-checkbox-group form-span-full">
            <label class="check-option">
                <input type="checkbox" name="is_featured" <?= !empty($form['is_featured']) ? 'checked' : '' ?>>
                <span>Đánh dấu nổi bật</span>
            </label>
            <label class="check-option">
                <input type="checkbox" name="is_active" <?= !isset($form['is_active']) || !empty($form['is_active']) ? 'checked' : '' ?>>
                <span>Hiển thị ngoài website</span>
            </label>
        </div>

        <div class="form-span-full">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Lưu cập nhật' : 'Tạo danh mục' ?></button>
        </div>
    </form>
</section>
