<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Workout
{
    public static function all(bool $activeOnly = false): array
    {
        $pdo = Database::getConnection();
        $sql = '
            SELECT w.*, COUNT(we.id) AS total_exercises
            FROM workouts w
            LEFT JOIN workout_exercises we ON w.id = we.workout_id
        ';
        if ($activeOnly) {
            $sql .= " WHERE w.status = 'active'";
        }
        $sql .= ' GROUP BY w.id ORDER BY w.id DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM workouts WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getExercises(int $workoutId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT we.*, e.name AS exercise_name, e.target_muscle, e.image AS exercise_image, e.video_url
            FROM workout_exercises we
            JOIN exercises e ON we.exercise_id = e.id
            WHERE we.workout_id = ?
            ORDER BY we.sort_order ASC, we.id ASC
        ');
        $stmt->execute([$workoutId]);
        return $stmt->fetchAll();
    }

    public static function create(array $data, array $exercises = []): int|false
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('
                INSERT INTO workouts (name, description, target_muscle, image, status, created_at, updated_at)
                VALUES (:name, :description, :target_muscle, :image, :status, NOW(), NOW())
            ');

            $stmt->execute([
                ':name'          => $data['name'],
                ':description'   => $data['description'] ?? null,
                ':target_muscle' => $data['target_muscle'] ?? null,
                ':image'         => $data['image'] ?? null,
                ':status'        => $data['status'] ?? 'active',
            ]);

            $workoutId = (int) $pdo->lastInsertId();

            if (!empty($exercises)) {
                $itemStmt = $pdo->prepare('
                    INSERT INTO workout_exercises (workout_id, exercise_id, sets, reps, duration_seconds, sort_order)
                    VALUES (:workout_id, :exercise_id, :sets, :reps, :duration_seconds, :sort_order)
                ');

                foreach ($exercises as $idx => $ex) {
                    if (empty($ex['exercise_id'])) continue;
                    $itemStmt->execute([
                        ':workout_id'        => $workoutId,
                        ':exercise_id'       => (int) $ex['exercise_id'],
                        ':sets'              => !empty($ex['sets']) ? (int) $ex['sets'] : null,
                        ':reps'              => !empty($ex['reps']) ? (int) $ex['reps'] : null,
                        ':duration_seconds'  => !empty($ex['duration_seconds']) ? (int) $ex['duration_seconds'] : null,
                        ':sort_order'        => (int) ($ex['sort_order'] ?? ($idx + 1)),
                    ]);
                }
            }

            $pdo->commit();
            return $workoutId;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error creating workout: ' . $e->getMessage());
            return false;
        }
    }

    public static function update(int $id, array $data, array $exercises = []): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('
                UPDATE workouts
                SET name = :name,
                    description = :description,
                    target_muscle = :target_muscle,
                    image = :image,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id
            ');

            $stmt->execute([
                ':id'            => $id,
                ':name'          => $data['name'],
                ':description'   => $data['description'] ?? null,
                ':target_muscle' => $data['target_muscle'] ?? null,
                ':image'         => $data['image'] ?? null,
                ':status'        => $data['status'] ?? 'active',
            ]);

            // Sync exercises
            $deleteStmt = $pdo->prepare('DELETE FROM workout_exercises WHERE workout_id = ?');
            $deleteStmt->execute([$id]);

            if (!empty($exercises)) {
                $itemStmt = $pdo->prepare('
                    INSERT INTO workout_exercises (workout_id, exercise_id, sets, reps, duration_seconds, sort_order)
                    VALUES (:workout_id, :exercise_id, :sets, :reps, :duration_seconds, :sort_order)
                ');

                foreach ($exercises as $idx => $ex) {
                    if (empty($ex['exercise_id'])) continue;
                    $itemStmt->execute([
                        ':workout_id'        => $id,
                        ':exercise_id'       => (int) $ex['exercise_id'],
                        ':sets'              => !empty($ex['sets']) ? (int) $ex['sets'] : null,
                        ':reps'              => !empty($ex['reps']) ? (int) $ex['reps'] : null,
                        ':duration_seconds'  => !empty($ex['duration_seconds']) ? (int) $ex['duration_seconds'] : null,
                        ':sort_order'        => (int) ($ex['sort_order'] ?? ($idx + 1)),
                    ]);
                }
            }

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error updating workout: ' . $e->getMessage());
            return false;
        }
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM workout_exercises WHERE workout_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM workouts WHERE id = ?')->execute([$id]);
            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM workouts')->fetchColumn();
    }
}
