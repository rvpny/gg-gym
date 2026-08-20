<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Exercise
{
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = '
            SELECT e.*, COUNT(we.id) AS total_workouts
            FROM exercises e
            LEFT JOIN workout_exercises we ON e.id = we.exercise_id
        ';
        if ($activeOnly) {
            $sql .= " WHERE e.status = 'active'";
        }
        $sql .= ' GROUP BY e.id ORDER BY e.name ASC';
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

    public static function getWorkouts(int $exerciseId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT w.*, we.sets, we.reps, we.duration_seconds, we.sort_order
            FROM workouts w
            JOIN workout_exercises we ON w.id = we.workout_id
            WHERE we.exercise_id = ?
            ORDER BY w.name ASC
        ');
        $stmt->execute([$exerciseId]);
        return $stmt->fetchAll();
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
        $pdo->beginTransaction();

        try {
            // Remove from workout_exercises pivot table
            $pdo->prepare('DELETE FROM workout_exercises WHERE exercise_id = ?')->execute([$id]);

            // Remove from exercises table
            $pdo->prepare('DELETE FROM exercises WHERE id = ?')->execute([$id]);

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error deleting exercise: ' . $e->getMessage());
            return false;
        }
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM exercises')->fetchColumn();
    }
}
