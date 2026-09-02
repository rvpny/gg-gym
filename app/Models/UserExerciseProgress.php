<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class UserExerciseProgress
{
    public static function getCompletedIds(int $userWorkoutId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT exercise_id FROM user_exercise_progress WHERE user_workout_id = ?');
        $stmt->execute([$userWorkoutId]);
        return array_column($stmt->fetchAll(), 'exercise_id');
    }

    public static function isCompleted(int $userWorkoutId, int $exerciseId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM user_exercise_progress WHERE user_workout_id = ? AND exercise_id = ?');
        $stmt->execute([$userWorkoutId, $exerciseId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function complete(int $userWorkoutId, int $exerciseId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT IGNORE INTO user_exercise_progress (user_workout_id, exercise_id, completed_at, completed_date)
            VALUES (?, ?, NOW(), CURDATE())
        ');
        return $stmt->execute([$userWorkoutId, $exerciseId]);
    }

    public static function uncomplete(int $userWorkoutId, int $exerciseId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM user_exercise_progress WHERE user_workout_id = ? AND exercise_id = ?');
        return $stmt->execute([$userWorkoutId, $exerciseId]);
    }

    public static function getTotalCompleted(int $userId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT COUNT(*) FROM user_exercise_progress uep
            JOIN user_workouts uw ON uep.user_workout_id = uw.id
            WHERE uw.user_id = ?
        ');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function getProgressByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT uw.id AS user_workout_id, w.name AS workout_name,
                   COUNT(DISTINCT we.id) AS total_exercises,
                   COUNT(DISTINCT uep.id) AS completed_exercises,
                   uw.status, uw.is_primary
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
}
