<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use RuntimeException;

class Product extends Model
{
    public function getFeatured(int $limit = 8): array
    {
        $sql = 'SELECT p.id, p.category_id, c.name AS category_name, c.slug AS category_slug, p.sku, p.slug, p.name,
                       p.short_description, p.price, p.original_price, p.stock, p.image_url, p.is_featured
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1 AND p.is_featured = 1
                ORDER BY p.created_at DESC
                LIMIT ?';

        return $this->db->select($sql, 'i', [$limit]);
    }

    public function getLatest(int $limit = 8): array
    {
        $sql = 'SELECT p.id, p.category_id, c.name AS category_name, c.slug AS category_slug, p.sku, p.slug, p.name,
                       p.short_description, p.price, p.original_price, p.stock, p.image_url, p.is_featured
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1
                ORDER BY p.created_at DESC
                LIMIT ?';

        return $this->db->select($sql, 'i', [$limit]);
    }

    public function paginate(array $filters): array
    {
        $page = max(1, (int) ($filters['page'] ?? 1));
        $limit = max(1, min(24, (int) ($filters['limit'] ?? 9)));
        $offset = ($page - 1) * $limit;
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $categorySlug = trim((string) ($filters['category'] ?? ''));
        $sort = (string) ($filters['sort'] ?? 'newest');

        $conditions = ['p.is_active = 1'];
        $types = '';
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(p.name LIKE ? OR p.sku LIKE ?)';
            $types .= 'ss';
            $likeKeyword = '%' . $keyword . '%';
            $params[] = $likeKeyword;
            $params[] = $likeKeyword;
        }

        if ($categorySlug !== '') {
            $conditions[] = 'c.slug = ?';
            $types .= 's';
            $params[] = $categorySlug;
        }

        $where = implode(' AND ', $conditions);
        $orderBy = match ($sort) {
            'price_asc' => 'p.price ASC, p.name ASC',
            'price_desc' => 'p.price DESC, p.name ASC',
            'name_asc' => 'p.name ASC',
            default => 'p.created_at DESC',
        };

        $countSql = "SELECT COUNT(*) FROM products p INNER JOIN categories c ON c.id = p.category_id WHERE {$where}";
        $total = $this->db->count($countSql, $types, $params);

        $listSql = "SELECT p.id, p.category_id, c.name AS category_name, c.slug AS category_slug, p.sku, p.slug, p.name,
                           p.short_description, p.description, p.price, p.original_price, p.stock, p.image_url, p.is_featured
                    FROM products p
                    INNER JOIN categories c ON c.id = p.category_id
                    WHERE {$where}
                    ORDER BY {$orderBy}
                    LIMIT ? OFFSET ?";

        $listTypes = $types . 'ii';
        $listParams = array_merge($params, [$limit, $offset]);
        $items = $this->db->select($listSql, $listTypes, $listParams);

        return [
            'items' => $items,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'total_pages' => max(1, (int) ceil($total / $limit)),
            ],
        ];
    }

    public function adminPaginate(array $filters): array
    {
        $page = max(1, (int) ($filters['page'] ?? 1));
        $limit = max(1, min(30, (int) ($filters['limit'] ?? 10)));
        $offset = ($page - 1) * $limit;
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $categoryId = (int) ($filters['category_id'] ?? 0);

        $conditions = ['1 = 1'];
        $types = '';
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.slug LIKE ?)';
            $types .= 'sss';
            $likeKeyword = '%' . $keyword . '%';
            $params[] = $likeKeyword;
            $params[] = $likeKeyword;
            $params[] = $likeKeyword;
        }

        if ($categoryId > 0) {
            $conditions[] = 'p.category_id = ?';
            $types .= 'i';
            $params[] = $categoryId;
        }

        $where = implode(' AND ', $conditions);
        $countSql = "SELECT COUNT(*) FROM products p WHERE {$where}";
        $total = $this->db->count($countSql, $types, $params);

        $listSql = "SELECT p.id, p.category_id, c.name AS category_name, p.sku, p.slug, p.name, p.price, p.original_price,
                           p.stock, p.image_url, p.is_featured, p.is_active, p.created_at
                    FROM products p
                    INNER JOIN categories c ON c.id = p.category_id
                    WHERE {$where}
                    ORDER BY p.created_at DESC
                    LIMIT ? OFFSET ?";
        $items = $this->db->select($listSql, $types . 'ii', array_merge($params, [$limit, $offset]));

        return [
            'items' => $items,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'total_pages' => max(1, (int) ceil($total / $limit)),
            ],
        ];
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = 'SELECT p.id, p.category_id, c.name AS category_name, c.slug AS category_slug, p.sku, p.slug, p.name,
                       p.short_description, p.description, p.price, p.original_price, p.stock, p.image_url, p.is_featured,
                       p.created_at
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.slug = ? AND p.is_active = 1
                LIMIT 1';

        return $this->db->first($sql, 's', [$slug]);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT p.id, p.category_id, c.name AS category_name, p.sku, p.slug, p.name, p.short_description, p.description,
                       p.price, p.original_price, p.stock, p.image_url, p.is_featured, p.is_active
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.id = ?
                LIMIT 1';

        return $this->db->first($sql, 'i', [$id]);
    }

    public function images(int $productId): array
    {
        $sql = 'SELECT id, image_url, sort_order
                FROM product_images
                WHERE product_id = ?
                ORDER BY sort_order ASC, id ASC';

        return $this->db->select($sql, 'i', [$productId]);
    }

    public function related(int $categoryId, int $exceptId, int $limit = 4): array
    {
        $sql = 'SELECT id, category_id, slug, name, short_description, price, original_price, stock, image_url
                FROM products
                WHERE is_active = 1 AND category_id = ? AND id <> ?
                ORDER BY is_featured DESC, created_at DESC
                LIMIT ?';

        return $this->db->select($sql, 'iii', [$categoryId, $exceptId, $limit]);
    }

    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE sku = ?';
        $types = 's';
        $params = [$sku];

        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $types .= 'i';
            $params[] = $excludeId;
        }

        return $this->db->count($sql, $types, $params) > 0;
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE slug = ?';
        $types = 's';
        $params = [$slug];

        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $types .= 'i';
            $params[] = $excludeId;
        }

        return $this->db->count($sql, $types, $params) > 0;
    }

    public function create(array $data, array $galleryImages = []): int
    {
        $connection = $this->db->getConnection();
        $connection->begin_transaction();

        try {
            $productId = $this->db->insert(
                'INSERT INTO products (category_id, sku, slug, name, short_description, description, price, original_price, stock, image_url, is_featured, is_active)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'isssssddisii',
                [
                    $data['category_id'],
                    $data['sku'],
                    $data['slug'],
                    $data['name'],
                    $data['short_description'],
                    $data['description'],
                    $data['price'],
                    $data['original_price'],
                    $data['stock'],
                    $data['image_url'],
                    $data['is_featured'],
                    $data['is_active'],
                ]
            );

            $this->replaceImages($productId, $galleryImages);
            $connection->commit();

            return $productId;
        } catch (\Throwable $exception) {
            $connection->rollback();
            throw $exception instanceof RuntimeException ? $exception : new RuntimeException($exception->getMessage(), 0, $exception);
        }
    }

    public function update(int $id, array $data, array $galleryImages = []): bool
    {
        $connection = $this->db->getConnection();
        $connection->begin_transaction();

        try {
            $this->db->execute(
                'UPDATE products
                 SET category_id = ?, sku = ?, slug = ?, name = ?, short_description = ?, description = ?, price = ?, original_price = ?,
                     stock = ?, image_url = ?, is_featured = ?, is_active = ?
                 WHERE id = ?',
                'isssssddisiii',
                [
                    $data['category_id'],
                    $data['sku'],
                    $data['slug'],
                    $data['name'],
                    $data['short_description'],
                    $data['description'],
                    $data['price'],
                    $data['original_price'],
                    $data['stock'],
                    $data['image_url'],
                    $data['is_featured'],
                    $data['is_active'],
                    $id,
                ]
            );

            $this->replaceImages($id, $galleryImages);
            $connection->commit();

            return true;
        } catch (\Throwable $exception) {
            $connection->rollback();
            throw $exception instanceof RuntimeException ? $exception : new RuntimeException($exception->getMessage(), 0, $exception);
        }
    }

    public function delete(int $id): bool
    {
        return $this->db->execute('DELETE FROM products WHERE id = ?', 'i', [$id]);
    }

    public function countLowStock(int $threshold = 20): int
    {
        return $this->db->count('SELECT COUNT(*) FROM products WHERE stock <= ?', 'i', [$threshold]);
    }

    private function replaceImages(int $productId, array $galleryImages): void
    {
        $this->db->execute('DELETE FROM product_images WHERE product_id = ?', 'i', [$productId]);

        $sortOrder = 1;
        foreach ($galleryImages as $imageUrl) {
            $this->db->insert(
                'INSERT INTO product_images (product_id, image_url, sort_order) VALUES (?, ?, ?)',
                'isi',
                [$productId, $imageUrl, $sortOrder]
            );
            $sortOrder++;
        }
    }
}
