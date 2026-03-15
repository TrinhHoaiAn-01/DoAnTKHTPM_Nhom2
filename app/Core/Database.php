<?php

declare(strict_types=1);

namespace App\Core;

use mysqli;
use RuntimeException;

class Database
{
    private string $host;
    private int $port;
    private string $user;
    private string $pass;
    private string $dbname;
    private mysqli $conn;

    public function __construct()
    {
        $this->host = (string) \config('database.host', 'localhost');
        $this->port = (int) \config('database.port', 3306);
        $this->user = (string) \config('database.user', 'root');
        $this->pass = (string) \config('database.pass', '');
        $this->dbname = (string) \config('database.dbname', 'DBQuanLyBanHang');

        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname, $this->port);

        if ($this->conn->connect_error) {
            throw new RuntimeException('Database connection failed: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function select(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->prepare($sql, $types, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $data;
    }

    public function first(string $sql, string $types = '', array $params = []): ?array
    {
        $rows = $this->select($sql, $types, $params);
        return $rows[0] ?? null;
    }

    public function execute(string $sql, string $types = '', array $params = []): bool
    {
        $stmt = $this->prepare($sql, $types, $params);
        $success = $stmt->execute();

        if (!$success) {
            throw new RuntimeException('Query failed: ' . $stmt->error);
        }

        $stmt->close();
        return true;
    }

    public function insert(string $sql, string $types = '', array $params = []): int
    {
        $stmt = $this->prepare($sql, $types, $params);
        $success = $stmt->execute();

        if (!$success) {
            throw new RuntimeException('Query failed: ' . $stmt->error);
        }

        $insertId = $stmt->insert_id ?: $this->conn->insert_id;
        $stmt->close();

        return (int) $insertId;
    }

    public function count(string $sql, string $types = '', array $params = []): int
    {
        $stmt = $this->prepare($sql, $types, $params);
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();

        return (int) ($total ?? 0);
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    public function close(): void
    {
        if ($this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }

    private function prepare(string $sql, string $types = '', array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Prepare failed: ' . $this->conn->error);
        }

        if ($types !== '' && $params !== []) {
            $stmt->bind_param($types, ...$params);
        }

        return $stmt;
    }
}
