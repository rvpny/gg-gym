<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class UserWorkout
{
    public static function getByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT uw.*, w.name AS workout_name, w.description AS workout_description,
                   w.target_muscle, w.image AS workout_image,
                   COUNT(DISTINCT we.id) AS total_exercises,
                   COUNT(DISTINCT uep.id) AS completed_exercises
            FROM user_workouts uw
            JOIN workouts w ON uw.workout_id = w.id
            LEFT JOIN workout_exercises we ON w.id = we.workout_id
            LEFT JOIN user_exercise_progress uep ON uw.id = uep.user_workout_id
            WHERE uw.user_id = ?
            GROUP BY uw.id
            ORDER BY uw.is_primary DESC, uw.started_at DESC
        ');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function findWithWorkout(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT uw.*, w.name AS workout_name, w.description AS workout_description,
                   w.target_muscle, w.image AS workout_image, w.status AS workout_status,
                   COUNT(DISTINCT we.id) AS total_exercises,
                   COUNT(DISTINCT uep.id) AS completed_exercises
            FROM user_workouts uw
            JOIN workouts w ON uw.workout_id = w.id
            LEFT JOIN workout_exercises we ON w.id = we.workout_id
            LEFT JOIN user_exercise_progress uep ON uw.id = uep.user_workout_id
            WHERE uw.id = ?
            GROUP BY uw.id
            LIMIT 1
        ');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByUserAndWorkout(int $userId, int $workoutId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT * FROM user_workouts
            WHERE user_id = ? AND workout_id = ?
            LIMIT 1
        ');
        $stmt->execute([$userId, $workoutId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getPrimary(int $userId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT * FROM user_workouts
            WHERE user_id = ? AND is_primary = 1 AND status = \'active\'
            LIMIT 1
        ');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function start(int $userId, int $workoutId, bool $isPrimary = false): int|false
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            if ($isPrimary) {
                $pdo->prepare('UPDATE user_workouts SET is_primary = 0 WHERE user_id = ?')->execute([$userId]);
            }

            $stmt = $pdo->prepare('
                INSERT INTO user_workouts (user_id, workout_id, is_primary, started_at, status)
                VALUES (?, ?, ?, NOW(), \'active\')
                ON DUPLICATE KEY UPDATE status = VALUES(status), is_primary = VALUES(is_primary)
            ');
            $stmt->execute([$userId, $workoutId, $isPrimary ? 1 : 0]);

            $id = (int) $pdo->lastInsertId();
            if ($id === 0) {
                $find = self::findByUserAndWorkout($userId, $workoutId);
                $id = $find ? (int) $find['id'] : false;
            }

            $pdo->commit();
            return $id;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error starting workout: ' . $e->getMessage());
            return false;
        }
    }

    public static function setPrimary(int $userWorkoutId, int $userId): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $pdo->prepare('UPDATE user_workouts SET is_primary = 0 WHERE user_id = ? AND is_primary = 1')->execute([$userId]);
            $stmt = $pdo->prepare('UPDATE user_workouts SET is_primary = 1 WHERE id = ? AND user_id = ?');
            $stmt->execute([$userWorkoutId, $userId]);

            $pdo->commit();
            return $stmt->rowCount() > 0;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error setting primary workout: ' . $e->getMessage());
            return false;
        }
    }

    public static function lockAllByUser(int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE user_workouts SET status = \'locked\' WHERE user_id = ? AND status = \'active\'');
        return $stmt->execute([$userId]);
    }

    public static function unlockAllByUser(int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE user_workouts SET status = \'active\' WHERE user_id = ? AND status = \'locked\'');
        return $stmt->execute([$userId]);
    }

    public static function countExercises(int $userWorkoutId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM workout_exercises WHERE workout_id = (SELECT workout_id FROM user_workouts WHERE id = ?)');
        $stmt->execute([$userWorkoutId]);
        return (int) $stmt->fetchColumn();
    }

    public static function countCompleted(int $userWorkoutId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM user_exercise_progress WHERE user_workout_id = ?');
        $stmt->execute([$userWorkoutId]);
        return (int) $stmt->fetchColumn();
    }

    public static function countByUser(int $userId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM user_workouts WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM user_exercise_progress WHERE user_workout_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM user_workouts WHERE id = ?')->execute([$id]);
            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error deleting user workout: ' . $e->getMessage());
            return false;
        }
    }
}
