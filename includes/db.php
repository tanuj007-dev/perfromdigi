<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

if (!function_exists('pdm_get_db')) {
    function pdm_get_db(): PDO
    {
        static $pdo = null;
        if ($pdo === null) {
            $host = pdm_env('DB_HOST', 'localhost');
            $port = pdm_env('DB_PORT', '3306');
            $dbname = pdm_env('DB_NAME', '');
            $username = pdm_env('DB_USER', '');
            $password = pdm_env('DB_PASSWORD', '');

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            try {
                $pdo = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new Exception("Database connection failed: " . $e->getMessage());
            }
        }
        return $pdo;
    }
}
