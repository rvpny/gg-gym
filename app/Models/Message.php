<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Message
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM messages WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO messages (name, email, phone, subject, message, status, created_at)
            VALUES (:name, :email, :phone, :subject, :message, :status, NOW())
        ');

        return $stmt->execute([
            ':name'    => $data['name'],
            ':email'   => $data['email'] ?? null,
            ':phone'   => $data['phone'] ?? null,
            ':subject' => $data['subject'] ?? 'Pesan dari Form Kontak',
            ':message' => $data['message'],
            ':status'  => 'unread',
        ]);
    }

    public static function markAsRead(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE messages SET status = 'read' WHERE id = ? AND status = 'unread'");
        return $stmt->execute([$id]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function countUnread(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'unread'")->fetchColumn();
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
    }
}
