<?php

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $envFile = dirname(__DIR__, 2) . '/.env';

            if (!file_exists($envFile)) {
                throw new RuntimeException('File konfigurasi .env tidak ditemukan.');
            }

            $env = parse_ini_file($envFile);

            $host = $env['DB_HOST'] ?? 'localhost';
            $dbname = $env['DB_NAME'] ?? '';
            $username = $env['DB_USER'] ?? 'root';
            $password = $env['DB_PASS'] ?? '';
            $charset = 'utf8mb4';

            $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $username, $password, $options);
            } catch (PDOException $e) {
                error_log('Database Connection Error: ' . $e->getMessage());
                throw new RuntimeException('Gagal terhubung ke database. Periksa konfigurasi kredensial.');
            }
        }

        return self::$instance;
    }
}
