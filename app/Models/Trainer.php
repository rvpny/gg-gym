<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Trainer
{
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT * FROM trainers';
        if ($activeOnly) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= ' ORDER BY id ASC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM trainers WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO trainers (name, specialization, description, price, price_detail, photo, status, created_at, updated_at)
            VALUES (:name, :specialization, :description, :price, :price_detail, :photo, :status, NOW(), NOW())
        ');

        return $stmt->execute([
            ':name'           => $data['name'],
            ':specialization' => $data['specialization'] ?? 'Pendampingan Trainer',
            ':description'    => $data['description'] ?? null,
            ':price'          => $data['price'] ?? 20000.00,
            ':price_detail'   => $data['price_detail'] ?? '4 pertemuan',
            ':photo'          => $data['photo'] ?? null,
            ':status'         => $data['status'] ?? 'active',
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            UPDATE trainers
            SET name = :name,
                specialization = :specialization,
                description = :description,
                price = :price,
                price_detail = :price_detail,
                photo = :photo,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ');

        return $stmt->execute([
            ':id'             => $id,
            ':name'           => $data['name'],
            ':specialization' => $data['specialization'] ?? 'Pendampingan Trainer',
            ':description'    => $data['description'] ?? null,
            ':price'          => $data['price'] ?? 20000.00,
            ':price_detail'   => $data['price_detail'] ?? '4 pertemuan',
            ':photo'          => $data['photo'] ?? null,
            ':status'         => $data['status'] ?? 'active',
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM trainers WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM trainers')->fetchColumn();
    }
}
