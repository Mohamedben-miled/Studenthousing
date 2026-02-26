<?php

/**
 * Fresh install: ensure database exists, drop all tables, run all migrations.
 * Run: php install_fresh.php
 */

declare(strict_types=1);

// 1. Ensure database exists
$envFile = __DIR__ . '/.env';
if (!file_exists($envFile)) {
    echo ".env not found. Copy .env.example to .env and set DB_*\n";
    exit(1);
}
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    if (strpos($line, '=') !== false) {
        [$name, $value] = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
    }
}
$dbName = $_ENV['DB_DATABASE'] ?? 'homeyhub';
$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$user = $_ENV['DB_USERNAME'] ?? 'root';
$pass = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdoNoDb = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdoNoDb->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Connect to database and drop all tables
$dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

echo "Dropping all tables...\n";
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

$stmt = $pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = " . $pdo->quote($dbName));
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    $pdo->exec("DROP TABLE IF EXISTS `" . str_replace('`', '``', $table) . "`");
}

$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "Dropped " . count($tables) . " table(s).\n";

// 3. Run all migrations in order
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

$dir = __DIR__ . '/migrations';
$files = glob($dir . '/*.php');
sort($files);

foreach ($files as $file) {
    $name = basename($file);
    $m = include $file;
    if (!is_array($m) || !isset($m['up'])) continue;

    $sql = $m['up'];
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $statement) {
        if ($statement === '') continue;
        try {
            $pdo->exec($statement);
        } catch (PDOException $e) {
            echo "Error in {$name}: " . $e->getMessage() . "\n";
            echo "Statement: " . substr($statement, 0, 100) . "...\n";
            exit(1);
        }
    }
    echo "Ran: {$name}\n";
}

$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "Done. All tables and seed data are in place.\n";
