<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    /**
     * Get all members with optional filters and joined membership info
     */
    public static function all(array $filters = []): array
    {
        $pdo = Database::getConnection();

        $sql = '
            SELECT 
                u.*,
                m.name AS membership_name,
                m.price AS membership_price,
                m.duration_days AS membership_duration,
                CASE 
                    WHEN u.end_date IS NOT NULL AND u.end_date < CURRENT_DATE() THEN 1
                    ELSE 0
                END AS is_expired,
                CASE 
                    WHEN u.end_date IS NOT NULL THEN DATEDIFF(u.end_date, CURRENT_DATE())
                    ELSE NULL
                END AS days_remaining
            FROM users u
            LEFT JOIN memberships m ON u.membership_id = m.id
            WHERE u.role = \'member\'
        ';

        $params = [];

        // Search by name, phone/whatsapp, or email
        if (!empty($filters['search'])) {
            $keyword = '%' . trim($filters['search']) . '%';
            $sql .= ' AND (u.name LIKE :search_name OR u.phone LIKE :search_phone OR u.email LIKE :search_email)';
            $params[':search_name'] = $keyword;
            $params[':search_phone'] = $keyword;
            $params[':search_email'] = $keyword;
        }

        // Filter by user account status (active / inactive)
        if (!empty($filters['status']) && in_array($filters['status'], ['active', 'inactive'])) {
            $sql .= ' AND u.status = :status';
            $params[':status'] = $filters['status'];
        }

        // Filter by membership package
        if (!empty($filters['membership_id'])) {
            $sql .= ' AND u.membership_id = :membership_id';
            $params[':membership_id'] = (int) $filters['membership_id'];
        }

        // Filter by membership active/expired state
        if (!empty($filters['membership_status'])) {
            if ($filters['membership_status'] === 'active') {
                $sql .= ' AND u.membership_id IS NOT NULL AND (u.end_date IS NULL OR u.end_date >= CURRENT_DATE())';
            } elseif ($filters['membership_status'] === 'expired') {
                $sql .= ' AND u.membership_id IS NOT NULL AND u.end_date < CURRENT_DATE()';
            } elseif ($filters['membership_status'] === 'none') {
                $sql .= ' AND u.membership_id IS NULL';
            }
        }

        $sql .= ' ORDER BY u.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find member by ID with joined membership data
     */
    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT 
                u.*,
                m.name AS membership_name,
                m.price AS membership_price,
                m.duration_days AS membership_duration,
                CASE 
                    WHEN u.end_date IS NOT NULL AND u.end_date < CURRENT_DATE() THEN 1
                    ELSE 0
                END AS is_expired,
                CASE 
                    WHEN u.end_date IS NOT NULL THEN DATEDIFF(u.end_date, CURRENT_DATE())
                    ELSE NULL
                END AS days_remaining
            FROM users u
            LEFT JOIN memberships m ON u.membership_id = m.id
            WHERE u.id = ? AND u.role = \'member\'
            LIMIT 1
        ');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Create a new member
     */
    public static function create(array $data): int|false
    {
        $pdo = Database::getConnection();

        try {
            $stmt = $pdo->prepare('
                INSERT INTO users (
                    name, email, password, activation_code, phone, membership_id,
                    start_date, end_date, notes, role, status,
                    created_at, updated_at
                ) VALUES (
                    :name, :email, :password, :activation_code, :phone, :membership_id,
                    :start_date, :end_date, :notes, \'member\', :status,
                    NOW(), NOW()
                )
            ');

            $passwordHash = !empty($data['password'])
                ? password_hash($data['password'], PASSWORD_BCRYPT)
                : null;

            $success = $stmt->execute([
                ':name'            => $data['name'],
                ':email'           => !empty($data['email']) ? $data['email'] : null,
                ':password'        => $passwordHash,
                ':activation_code' => $data['activation_code'] ?? null,
                ':phone'           => !empty($data['phone']) ? $data['phone'] : null,
                ':membership_id'   => !empty($data['membership_id']) ? (int) $data['membership_id'] : null,
                ':start_date'      => !empty($data['start_date']) ? $data['start_date'] : null,
                ':end_date'        => !empty($data['end_date']) ? $data['end_date'] : null,
                ':notes'           => !empty($data['notes']) ? $data['notes'] : null,
                ':status'          => in_array($data['status'] ?? 'active', ['active', 'inactive']) ? $data['status'] : 'active',
            ]);

            return $success ? (int) $pdo->lastInsertId() : false;
        } catch (\PDOException $e) {
            error_log('Error creating member: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update an existing member (password is managed by activation flow, never here)
     */
    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();

        try {
            $stmt = $pdo->prepare('
                UPDATE users SET
                    name = :name,
                    email = :email,
                    phone = :phone,
                    membership_id = :membership_id,
                    start_date = :start_date,
                    end_date = :end_date,
                    notes = :notes,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id AND role = \'member\'
            ');

            return $stmt->execute([
                ':id'            => $id,
                ':name'          => $data['name'],
                ':email'         => !empty($data['email']) ? $data['email'] : null,
                ':phone'         => !empty($data['phone']) ? $data['phone'] : null,
                ':membership_id' => !empty($data['membership_id']) ? (int) $data['membership_id'] : null,
                ':start_date'    => !empty($data['start_date']) ? $data['start_date'] : null,
                ':end_date'      => !empty($data['end_date']) ? $data['end_date'] : null,
                ':notes'         => !empty($data['notes']) ? $data['notes'] : null,
                ':status'        => in_array($data['status'] ?? 'active', ['active', 'inactive']) ? $data['status'] : 'active',
            ]);
        } catch (\PDOException $e) {
            error_log('Error updating member: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Toggle status between active and inactive
     */
    public static function toggleStatus(int $id): bool
    {
        $pdo = Database::getConnection();
        try {
            $stmt = $pdo->prepare('
                UPDATE users
                SET status = IF(status = \'active\', \'inactive\', \'active\'),
                    updated_at = NOW()
                WHERE id = ? AND role = \'member\'
            ');
            return $stmt->execute([$id]);
        } catch (\PDOException $e) {
            error_log('Error toggling member status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a member and clean up related records
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            // Delete user exercise progress first
            $pdo->prepare('
                DELETE uep FROM user_exercise_progress uep
                JOIN user_workouts uw ON uep.user_workout_id = uw.id
                WHERE uw.user_id = ?
            ')->execute([$id]);

            // Delete user workouts
            $pdo->prepare('DELETE FROM user_workouts WHERE user_id = ?')->execute([$id]);

            // Delete user
            $pdo->prepare('DELETE FROM users WHERE id = ? AND role = \'member\'')->execute([$id]);

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('Error deleting member: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Statistics helpers
     */
    public static function count(array $filters = []): int
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT COUNT(*) FROM users WHERE role = \'member\'';
        return (int) $pdo->query($sql)->fetchColumn();
    }

    public static function countActive(): int
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT COUNT(*) FROM users WHERE role = \'member\' AND status = \'active\'';
        return (int) $pdo->query($sql)->fetchColumn();
    }

    public static function countExpiringSoon(int $days = 7): int
    {
        $pdo = Database::getConnection();
        $sql = '
            SELECT COUNT(*) FROM users 
            WHERE role = \'member\' 
              AND status = \'active\'
              AND end_date IS NOT NULL 
              AND end_date >= CURRENT_DATE() 
              AND end_date <= DATE_ADD(CURRENT_DATE(), INTERVAL ? DAY)
        ';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$days]);
        return (int) $stmt->fetchColumn();
    }

    public static function countExpired(): int
    {
        $pdo = Database::getConnection();
        $sql = '
            SELECT COUNT(*) FROM users 
            WHERE role = \'member\' 
              AND end_date IS NOT NULL 
              AND end_date < CURRENT_DATE()
        ';
        return (int) $pdo->query($sql)->fetchColumn();
    }

    /**
     * Generate a unique activation code for the member website account
     */
    public static function newActivationCode(): string
    {
        $pdo = Database::getConnection();
        do {
            $code = strtoupper(bin2hex(random_bytes(5)));
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE activation_code = ?');
            $stmt->execute([$code]);
        } while ((int) $stmt->fetchColumn() > 0);

        return $code;
    }

    /**
     * Find a member by email OR phone identifier
     */
    public static function findByIdentifier(string $identifier): ?array
    {
        $identifier = trim($identifier);
        if ($identifier === '') {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $identifier);
        $digits62 = self::normalizePhone($digits);

        // Compare both raw and 62-normalized forms on both sides, so a member
        // stored as 08xx is still found when the user types the 62xx form.
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT * FROM users
            WHERE role = \'member\'
              AND (email = :identifier
                   OR REPLACE(phone, \'+\', \'\') = :digits
                   OR IF(REPLACE(phone, \'+\', \'\') LIKE \'0%\',
                         CONCAT(\'62\', SUBSTRING(REPLACE(phone, \'+\', \'\'), 2)),
                         REPLACE(phone, \'+\', \'\')) = :digits62)
            LIMIT 1
        ');
        $stmt->execute([
            ':identifier' => $identifier,
            ':digits'     => $digits,
            ':digits62'   => $digits62,
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Verify member login credentials (email/phone + password)
     */
    public static function verifyCredentials(string $identifier, string $password): ?array
    {
        $member = self::findByIdentifier($identifier);
        if (!$member) {
            return null;
        }
        if ($member['status'] !== 'active' || empty($member['password'])) {
            return null;
        }
        if (!password_verify($password, $member['password'])) {
            return null;
        }
        return $member;
    }

    /**
     * Set member website password (activation) and mark account activated
     */
    public static function activateAccount(int $id, string $password): bool
    {
        $pdo = Database::getConnection();
        try {
            $stmt = $pdo->prepare('
                UPDATE users
                SET password = :password,
                    activation_code = NULL,
                    activated_at = NOW(),
                    updated_at = NOW()
                WHERE id = :id AND role = \'member\'
            ');
            return $stmt->execute([
                ':id'       => $id,
                ':password' => password_hash($password, PASSWORD_BCRYPT),
            ]);
        } catch (\PDOException $e) {
            error_log('Error activating member account: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Normalize a phone-like identifier to digits only for fuzzy lookup
     */
    private static function normalizePhone(string $value): string
    {
        $digits = preg_replace('/[^0-9]/', '', $value);
        if ($digits !== '' && str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        return $digits;
    }

    /**
     * Check if member has an active (non-expired) membership
     */
    public static function isMembershipActive(int $userId): bool
    {
        $member = self::find($userId);
        if (!$member) return false;
        if (empty($member['membership_id'])) return false;
        if (!empty($member['is_expired'])) return false;
        return true;
    }

    /**
     * Update workout streak based on last activity date
     */
    public static function updateStreak(int $userId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT streak_count, last_workout_date FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) return false;

        $today = date('Y-m-d');
        $lastDate = $user['last_workout_date'];
        $streak = (int) $user['streak_count'];

        if ($lastDate === $today) {
            return true;
        }

        if ($lastDate === null) {
            $streak = 1;
        } elseif ($lastDate === date('Y-m-d', strtotime('-1 day'))) {
            $streak += 1;
        } else {
            $streak = 1;
        }

        $update = $pdo->prepare('UPDATE users SET streak_count = ?, last_workout_date = ?, updated_at = NOW() WHERE id = ?');
        return $update->execute([$streak, $today, $userId]);
    }

    /**
     * Get member data with computed membership expiry check
     */
    public static function isExpired(int $userId): bool
    {
        $member = self::find($userId);
        if (!$member) return true;
        if (empty($member['membership_id'])) return true;
        return !empty($member['is_expired']);
    }
}
