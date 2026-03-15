<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class ContactMessage extends Model
{
    public function create(array $data): int
    {
        $sql = 'INSERT INTO contact_messages (full_name, email, phone, subject, message)
                VALUES (?, ?, ?, ?, ?)';

        return $this->db->insert($sql, 'sssss', [
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $data['subject'],
            $data['message'],
        ]);
    }
}
