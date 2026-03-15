<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT u.id, u.role_id, r.name AS role_name, u.full_name, u.email, u.password_hash, u.phone, u.address, u.status, u.created_at
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE u.email = ? LIMIT 1';

        return $this->db->first($sql, 's', [$email]);
    }

    public function findById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }

        $sql = 'SELECT u.id, u.role_id, r.name AS role_name, u.full_name, u.email, u.phone, u.address, u.status, u.created_at
                FROM users u
                INNER JOIN roles r ON r.id = u.role_id
                WHERE u.id = ? LIMIT 1';

        return $this->db->first($sql, 'i', [$id]);
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = ?';
        $types = 's';
        $params = [$email];

        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $types .= 'i';
            $params[] = $excludeId;
        }

        return $this->db->count($sql, $types, $params) > 0;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO users (role_id, full_name, email, password_hash, phone, address, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)';

        return $this->db->insert($sql, 'issssss', [
            $data['role_id'],
            $data['full_name'],
            $data['email'],
            $data['password_hash'],
            $data['phone'],
            $data['address'],
            $data['status'] ?? 'active',
        ]);
    }

    public function updateProfile(int $id, array $data): bool
    {
        $sql = 'UPDATE users SET full_name = ?, phone = ?, address = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?';
        return $this->db->execute($sql, 'sssi', [
            $data['full_name'],
            $data['phone'],
            $data['address'],
            $id,
        ]);
    }

    public function updatePasswordHash(int $id, string $passwordHash): bool
    {
        $sql = 'UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?';
        return $this->db->execute($sql, 'si', [$passwordHash, $id]);
    }
}
