<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Membership
{
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT * FROM memberships';
        if ($activeOnly) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= ' ORDER BY price ASC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM memberships WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO memberships (name, duration_days, price, description, benefits, status, created_at, updated_at)
            VALUES (:name, :duration_days, :price, :description, :benefits, :status, NOW(), NOW())
        ');

        return $stmt->execute([
            ':name'          => $data['name'],
            ':duration_days' => $data['duration_days'],
            ':price'         => $data['price'],
            ':description'   => $data['description'] ?? null,
            ':benefits'      => $data['benefits'] ?? null,
            ':status'        => $data['status'] ?? 'active',
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            UPDATE memberships
            SET name = :name,
                duration_days = :duration_days,
                price = :price,
                description = :description,
                benefits = :benefits,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ');

        return $stmt->execute([
            ':id'            => $id,
            ':name'          => $data['name'],
            ':duration_days' => $data['duration_days'],
            ':price'         => $data['price'],
            ':description'   => $data['description'] ?? null,
            ':benefits'      => $data['benefits'] ?? null,
            ':status'        => $data['status'] ?? 'active',
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM memberships WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM memberships')->fetchColumn();
    }
}
