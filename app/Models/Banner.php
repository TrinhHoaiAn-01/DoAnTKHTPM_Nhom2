<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Banner extends Model
{
    public function active(): array
    {
        $sql = 'SELECT id, title, subtitle, image_url, link_url
                FROM banners
                WHERE is_active = 1
                  AND (start_date IS NULL OR start_date <= CURDATE())
                  AND (end_date IS NULL OR end_date >= CURDATE())
                ORDER BY sort_order ASC, id DESC';

        return $this->db->select($sql);
    }
}
