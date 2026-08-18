<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Admin
{
    public static function findByUsername(string $username): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, name, username, email, role, status, created_at FROM admins WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    }

    public static function verifyCredentials(string $username, string $password): ?array
    {
        $admin = self::findByUsername($username);
        if (!$admin) {
            return null;
        }

        if ($admin['status'] !== 'active') {
            return null;
        }

        if (!password_verify($password, $admin['password'])) {
            return null;
        }

        return $admin;
    }
}
