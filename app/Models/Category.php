<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    public function allActive(): array
    {
        $sql = 'SELECT c.id, c.name, c.slug, c.description, c.image_url, c.is_featured, c.sort_order,
                       COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
                WHERE c.is_active = 1
                GROUP BY c.id
                ORDER BY c.sort_order ASC, c.name ASC';

        return $this->db->select($sql);
    }

    public function adminAll(): array
    {
        $sql = 'SELECT c.id, c.name, c.slug, c.description, c.image_url, c.is_featured, c.sort_order, c.is_active, c.created_at,
                       COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id
                ORDER BY c.sort_order ASC, c.name ASC';

        return $this->db->select($sql);
    }

    public function featured(int $limit = 6): array
    {
        $sql = 'SELECT id, name, slug, description, image_url
                FROM categories
                WHERE is_active = 1 AND is_featured = 1
                ORDER BY sort_order ASC, name ASC
                LIMIT ?';

        return $this->db->select($sql, 'i', [$limit]);
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = 'SELECT id, name, slug, description, image_url, is_featured
                FROM categories
                WHERE slug = ? AND is_active = 1
                LIMIT 1';

        return $this->db->first($sql, 's', [$slug]);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, name, slug, description, image_url, is_featured, sort_order, is_active
                FROM categories
                WHERE id = ?
                LIMIT 1';

        return $this->db->first($sql, 'i', [$id]);
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE slug = ?';
        $types = 's';
        $params = [$slug];

        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $types .= 'i';
            $params[] = $excludeId;
        }

        return $this->db->count($sql, $types, $params) > 0;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO categories (name, slug, description, image_url, is_featured, sort_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?)';

        return $this->db->insert($sql, 'ssssiii', [
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['image_url'],
            $data['is_featured'],
            $data['sort_order'],
            $data['is_active'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE categories
                SET name = ?, slug = ?, description = ?, image_url = ?, is_featured = ?, sort_order = ?, is_active = ?
                WHERE id = ?';

        return $this->db->execute($sql, 'ssssiiii', [
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['image_url'],
            $data['is_featured'],
            $data['sort_order'],
            $data['is_active'],
            $id,
        ]);
    }

    public function hasProducts(int $id): bool
    {
        return $this->db->count('SELECT COUNT(*) FROM products WHERE category_id = ?', 'i', [$id]) > 0;
    }

    public function delete(int $id): bool
    {
        return $this->db->execute('DELETE FROM categories WHERE id = ?', 'i', [$id]);
    }
}
