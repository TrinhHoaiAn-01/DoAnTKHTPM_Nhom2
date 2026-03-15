<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use App\Models\Product;

class AdminCatalogService
{
    public function dashboardData(): array
    {
        $categoryModel = new Category();
        $productModel = new Product();

        $categories = $categoryModel->adminAll();
        $products = $productModel->adminPaginate(['page' => 1, 'limit' => 5]);

        return [
            'metrics' => [
                'categories' => count($categories),
                'featured_categories' => count(array_filter($categories, static fn (array $item): bool => (int) $item['is_featured'] === 1)),
                'products' => (int) $products['pagination']['total'],
                'low_stock' => $productModel->countLowStock(20),
            ],
            'recentProducts' => $products['items'],
            'categories' => array_slice($categories, 0, 5),
        ];
    }

    public function categoryIndexData(): array
    {
        return [
            'categories' => (new Category())->adminAll(),
        ];
    }

    public function categoryFormData(?int $id = null): array
    {
        $category = $id !== null ? (new Category())->findById($id) : null;
        if ($category !== null) {
            $category = $this->normalizeImageField($category);
        }

        return [
            'category' => $category,
            'errors' => [],
            'form' => $category ?? [
                'name' => '',
                'slug' => '',
                'description' => '',
                'image_url' => '',
                'is_featured' => 0,
                'sort_order' => 0,
                'is_active' => 1,
            ],
        ];
    }

    public function saveCategory(array $payload, ?int $id = null): array
    {
        $name = trim((string) ($payload['name'] ?? ''));
        $slug = trim((string) ($payload['slug'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $imageUrl = $this->normalizeImageInput((string) ($payload['image_url'] ?? ''));
        $sortOrder = (int) ($payload['sort_order'] ?? 0);
        $isFeatured = isset($payload['is_featured']) ? 1 : 0;
        $isActive = isset($payload['is_active']) ? 1 : 0;

        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Tên danh mục là bắt buộc.';
        }

        $slug = $slug !== '' ? \str_slug($slug) : \str_slug($name);
        if ($slug === '') {
            $errors['slug'] = 'Slug không hợp lệ.';
        }

        $categoryModel = new Category();
        if ($slug !== '' && $categoryModel->slugExists($slug, $id)) {
            $errors['slug'] = 'Slug danh mục đã tồn tại.';
        }

        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'image_url' => $imageUrl,
            'is_featured' => $isFeatured,
            'sort_order' => $sortOrder,
            'is_active' => $isActive,
        ];

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors, 'form' => $data];
        }

        if ($id === null) {
            $newId = $categoryModel->create($data);
            return ['success' => true, 'category' => $categoryModel->findById($newId)];
        }

        $categoryModel->update($id, $data);
        return ['success' => true, 'category' => $categoryModel->findById($id)];
    }

    public function deleteCategory(int $id): array
    {
        $categoryModel = new Category();
        $category = $categoryModel->findById($id);

        if ($category === null) {
            return ['success' => false, 'message' => 'Không tìm thấy danh mục.'];
        }

        if ($categoryModel->hasProducts($id)) {
            return ['success' => false, 'message' => 'Không thể xóa danh mục đang chứa sản phẩm.'];
        }

        $categoryModel->delete($id);

        return ['success' => true, 'message' => 'Đã xóa danh mục thành công.'];
    }

    public function productIndexData(array $filters): array
    {
        $filters = [
            'keyword' => trim((string) ($filters['keyword'] ?? '')),
            'category_id' => (int) ($filters['category_id'] ?? 0),
            'page' => max(1, (int) ($filters['page'] ?? 1)),
            'limit' => 10,
        ];

        return [
            'filters' => $filters,
            'categories' => (new Category())->adminAll(),
            'results' => (new Product())->adminPaginate($filters),
        ];
    }

    public function productFormData(?int $id = null): array
    {
        $productModel = new Product();
        $product = $id !== null ? $productModel->findById($id) : null;
        if ($product !== null) {
            $product = $this->normalizeImageField($product);
        }

        $galleryImages = [];
        if ($id !== null) {
            $galleryImages = array_values(array_filter(
                array_map([$this, 'normalizeImageInput'], array_column($productModel->images($id), 'image_url')),
                static fn (string $value): bool => $value !== ''
            ));
        }

        return [
            'product' => $product,
            'errors' => [],
            'categories' => (new Category())->adminAll(),
            'form' => $product ?? [
                'category_id' => 0,
                'sku' => '',
                'slug' => '',
                'name' => '',
                'short_description' => '',
                'description' => '',
                'price' => '',
                'original_price' => '',
                'stock' => 0,
                'image_url' => '',
                'is_featured' => 0,
                'is_active' => 1,
            ],
            'gallery_images' => implode(PHP_EOL, $galleryImages),
        ];
    }

    public function saveProduct(array $payload, ?int $id = null): array
    {
        $categoryId = (int) ($payload['category_id'] ?? 0);
        $sku = strtoupper(trim((string) ($payload['sku'] ?? '')));
        $name = trim((string) ($payload['name'] ?? ''));
        $slug = trim((string) ($payload['slug'] ?? ''));
        $shortDescription = trim((string) ($payload['short_description'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $price = (float) ($payload['price'] ?? 0);
        $originalPrice = (float) ($payload['original_price'] ?? 0);
        $stock = max(0, (int) ($payload['stock'] ?? 0));
        $imageUrl = $this->normalizeImageInput((string) ($payload['image_url'] ?? ''));
        $isFeatured = isset($payload['is_featured']) ? 1 : 0;
        $isActive = isset($payload['is_active']) ? 1 : 0;
        $galleryImages = $this->normalizeGalleryImages((string) ($payload['gallery_images'] ?? ''));

        $errors = [];
        $categoryModel = new Category();
        if ($categoryId <= 0 || $categoryModel->findById($categoryId) === null) {
            $errors['category_id'] = 'Vui lòng chọn danh mục hợp lệ.';
        }

        if ($sku === '') {
            $errors['sku'] = 'SKU là bắt buộc.';
        }

        if ($name === '') {
            $errors['name'] = 'Tên sản phẩm là bắt buộc.';
        }

        if ($price < 0) {
            $errors['price'] = 'Giá bán không hợp lệ.';
        }

        if ($originalPrice < 0) {
            $errors['original_price'] = 'Giá gốc không hợp lệ.';
        }

        if ($originalPrice === 0.0) {
            $originalPrice = $price;
        }

        $slug = $slug !== '' ? \str_slug($slug) : \str_slug($name);
        if ($slug === '') {
            $errors['slug'] = 'Slug không hợp lệ.';
        }

        $productModel = new Product();
        if ($sku !== '' && $productModel->skuExists($sku, $id)) {
            $errors['sku'] = 'SKU đã tồn tại.';
        }

        if ($slug !== '' && $productModel->slugExists($slug, $id)) {
            $errors['slug'] = 'Slug sản phẩm đã tồn tại.';
        }

        $data = [
            'category_id' => $categoryId,
            'sku' => $sku,
            'slug' => $slug,
            'name' => $name,
            'short_description' => $shortDescription,
            'description' => $description,
            'price' => $price,
            'original_price' => $originalPrice,
            'stock' => $stock,
            'image_url' => $imageUrl,
            'is_featured' => $isFeatured,
            'is_active' => $isActive,
        ];

        if ($errors !== []) {
            return [
                'success' => false,
                'errors' => $errors,
                'form' => $data,
                'gallery_images' => implode(PHP_EOL, $galleryImages),
            ];
        }

        if ($id === null) {
            $newId = $productModel->create($data, $galleryImages);
            return ['success' => true, 'product' => $productModel->findById($newId)];
        }

        $productModel->update($id, $data, $galleryImages);
        return ['success' => true, 'product' => $productModel->findById($id)];
    }

    public function deleteProduct(int $id): array
    {
        $productModel = new Product();
        $product = $productModel->findById($id);

        if ($product === null) {
            return ['success' => false, 'message' => 'Không tìm thấy sản phẩm.'];
        }

        $productModel->delete($id);
        return ['success' => true, 'message' => 'Đã xóa sản phẩm thành công.'];
    }

    private function normalizeGalleryImages(string $raw): array
    {
        $lines = preg_split('/\R/u', $raw) ?: [];
        $images = [];

        foreach ($lines as $line) {
            $line = $this->normalizeImageInput($line);
            if ($line !== '') {
                $images[] = $line;
            }
        }

        return $images;
    }

    private function normalizeImageField(array $item): array
    {
        if (array_key_exists('image_url', $item)) {
            $item['image_url'] = $this->normalizeImageInput((string) $item['image_url']);
        }

        return $item;
    }

    private function normalizeImageInput(string $value): string
    {
        return \normalize_image_reference($value);
    }
}
