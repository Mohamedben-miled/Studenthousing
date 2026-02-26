<?php

$bootstrap = require __DIR__ . '/bootstrap.php';
$pdo = $bootstrap['pdo'];
$pdo->exec("CREATE TABLE IF NOT EXISTS _migrations (name VARCHAR(255) PRIMARY KEY, run_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$files = glob(__DIR__ . '/migrations/*.php');
sort($files);
foreach ($files as $f) {
    $name = basename($f);
    $stmt = $pdo->query("SELECT 1 FROM _migrations WHERE name = " . $pdo->quote($name));
    if (!$stmt->fetch()) {
        $pdo->prepare("INSERT IGNORE INTO _migrations (name) VALUES (?)")->execute([$name]);
        echo "Registered: $name\n";
    }
}
echo "Migrations synced.\n";
