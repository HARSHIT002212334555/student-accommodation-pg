<?php
/**
 * Database Connection & Session Initialization
 * Uses PDO with MySQL by default (supports env vars for cloud hosting).
 * Automatically falls back to local SQLite demo DB only when running locally
 * without MySQL and database/pglife_demo.sqlite exists.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function get_db_connection(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $driver = getenv('DB_DRIVER') ?: 'mysql';
    $sqlitePath = getenv('DB_SQLITE_PATH') ?: __DIR__ . '/../database/pglife_demo.sqlite';

    if ($driver === 'sqlite') {
        $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $dbname = getenv('DB_NAME') ?: 'pglife';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        // Local dev convenience: if no explicit DB_HOST is set and demo SQLite exists, use it
        if (getenv('DB_HOST') === false && file_exists($sqlitePath)) {
            $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON;');
            return $pdo;
        }

        http_response_code(500);
        if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Database connection failed. Please verify config/database.php credentials and import database/pglife.sql.'
            ]);
            exit;
        }
        die('Database connection error. Please configure MySQL credentials in config/database.php and import database/pglife.sql.');
    }

    return $pdo;
}
