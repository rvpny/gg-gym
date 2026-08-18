<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Gallery
{
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT * FROM gallery';
        if ($activeOnly) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= ' ORDER BY sort_order ASC, id DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM gallery WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO gallery (title, image, description, category, sort_order, status, created_at, updated_at)
            VALUES (:title, :image, :description, :category, :sort_order, :status, NOW(), NOW())
        ');

        return $stmt->execute([
            ':title'       => $data['title'] ?? null,
            ':image'       => $data['image'],
            ':description' => $data['description'] ?? null,
            ':category'    => $data['category'] ?? 'facility',
            ':sort_order'  => (int) ($data['sort_order'] ?? 0),
            ':status'      => $data['status'] ?? 'active',
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            UPDATE gallery
            SET title = :title,
                image = :image,
                description = :description,
                category = :category,
                sort_order = :sort_order,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ');

        return $stmt->execute([
            ':id'          => $id,
            ':title'       => $data['title'] ?? null,
            ':image'       => $data['image'],
            ':description' => $data['description'] ?? null,
            ':category'    => $data['category'] ?? 'facility',
            ':sort_order'  => (int) ($data['sort_order'] ?? 0),
            ':status'      => $data['status'] ?? 'active',
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM gallery WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
    }
}
