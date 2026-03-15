<?php
$isEdit = ($mode ?? 'create') === 'edit';
$title = $isEdit ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm';
$action = $isEdit
    ? base_url('admin/products/' . $product['id'] . '/edit')
    : base_url('admin/products/create');
?>

<section class="admin-page-head">
    <div>
        <span class="eyebrow">CRUD sản phẩm</span>
        <h2><?= e($title) ?></h2>
    </div>
    <a class="btn btn-secondary" href="<?= e(base_url('admin/products')) ?>">Quay lại</a>
</section>

<section class="panel">
    <form method="post" action="<?= e($action) ?>" class="form-grid two-col">
        <div>
            <label>Danh mục</label>
            <select name="category_id" required>
                <option value="0">Chọn danh mục</option>
                <?php foreach ($categories as $categoryOption): ?>
                    <option value="<?= (int) $categoryOption['id'] ?>" <?= (int) ($form['category_id'] ?? 0) === (int) $categoryOption['id'] ? 'selected' : '' ?>>
                        <?= e($categoryOption['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['category_id'])): ?><small class="error-text"><?= e($errors['category_id']) ?></small><?php endif; ?>
        </div>

        <div>
            <label>SKU</label>
            <input type="text" name="sku" value="<?= e((string) ($form['sku'] ?? '')) ?>" required>
            <?php if (!empty($errors['sku'])): ?><small class="error-text"><?= e($errors['sku']) ?></small><?php endif; ?>
        </div>

        <div>
            <label>Tên sản phẩm</label>
            <input type="text" name="name" value="<?= e((string) ($form['name'] ?? '')) ?>" required>
            <?php if (!empty($errors['name'])): ?><small class="error-text"><?= e($errors['name']) ?></small><?php endif; ?>
        </div>

        <div>
            <label>Slug</label>
            <input type="text" name="slug" value="<?= e((string) ($form['slug'] ?? '')) ?>" placeholder="de-trong-de-tu-dong-sinh">
            <?php if (!empty($errors['slug'])): ?><small class="error-text"><?= e($errors['slug']) ?></small><?php endif; ?>
        </div>

        <div class="form-span-full">
            <label>Mô tả ngắn</label>
            <input type="text" name="short_description" value="<?= e((string) ($form['short_description'] ?? '')) ?>">
        </div>

        <div class="form-span-full">
            <label>Mô tả chi tiết</label>
            <textarea name="description" rows="6"><?= e((string) ($form['description'] ?? '')) ?></textarea>
        </div>

        <div>
            <label>Giá bán</label>
            <input type="number" step="0.01" name="price" value="<?= e((string) ($form['price'] ?? '0')) ?>" min="0" required>
            <?php if (!empty($errors['price'])): ?><small class="error-text"><?= e($errors['price']) ?></small><?php endif; ?>
        </div>

        <div>
            <label>Giá gốc</label>
            <input type="number" step="0.01" name="original_price" value="<?= e((string) ($form['original_price'] ?? '0')) ?>" min="0">
            <?php if (!empty($errors['original_price'])): ?><small class="error-text"><?= e($errors['original_price']) ?></small><?php endif; ?>
        </div>

        <div>
            <label>Tồn kho</label>
            <input type="number" name="stock" value="<?= e((string) ($form['stock'] ?? '0')) ?>" min="0">
        </div>

        <div>
            <label>Ảnh đại diện URL</label>
            <input type="text" name="image_url" value="<?= e((string) ($form['image_url'] ?? '')) ?>">
        </div>

        <div class="form-span-full">
            <label>Gallery ảnh URL</label>
            <textarea name="gallery_images" rows="5" placeholder="Mỗi dòng một URL ảnh"><?= e((string) ($gallery_images ?? '')) ?></textarea>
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
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Lưu cập nhật' : 'Tạo sản phẩm' ?></button>
        </div>
    </form>
</section>
