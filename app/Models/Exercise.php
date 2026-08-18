<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Exercise
{
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT * FROM exercises';
        if ($activeOnly) {
            $sql .= " WHERE status = 'active'";
        }
        $sql .= ' ORDER BY name ASC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM exercises WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int|false
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO exercises (name, description, target_muscle, instructions, image, video_url, status, created_at, updated_at)
            VALUES (:name, :description, :target_muscle, :instructions, :image, :video_url, :status, NOW(), NOW())
        ');

        $success = $stmt->execute([
            ':name'          => $data['name'],
            ':description'   => $data['description'] ?? null,
            ':target_muscle' => $data['target_muscle'] ?? null,
            ':instructions'  => $data['instructions'] ?? null,
            ':image'         => $data['image'] ?? null,
            ':video_url'     => $data['video_url'] ?? null,
            ':status'        => $data['status'] ?? 'active',
        ]);

        return $success ? (int) $pdo->lastInsertId() : false;
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            UPDATE exercises
            SET name = :name,
                description = :description,
                target_muscle = :target_muscle,
                instructions = :instructions,
                image = :image,
                video_url = :video_url,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ');

        return $stmt->execute([
            ':id'            => $id,
            ':name'          => $data['name'],
            ':description'   => $data['description'] ?? null,
            ':target_muscle' => $data['target_muscle'] ?? null,
            ':instructions'  => $data['instructions'] ?? null,
            ':image'         => $data['image'] ?? null,
            ':video_url'     => $data['video_url'] ?? null,
            ':status'        => $data['status'] ?? 'active',
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM exercises WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM exercises')->fetchColumn();
    }
}
