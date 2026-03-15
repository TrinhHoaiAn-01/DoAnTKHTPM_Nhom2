<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Page extends Model
{
    public function findBySlug(string $slug): ?array
    {
        $sql = 'SELECT id, slug, title, excerpt, content
                FROM pages
                WHERE slug = ? AND is_active = 1
                LIMIT 1';

        return $this->db->first($sql, 's', [$slug]);
    }
}
