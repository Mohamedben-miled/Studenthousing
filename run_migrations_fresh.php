<?php

$bootstrap = require __DIR__ . '/bootstrap.php';
$pdo = $bootstrap['pdo'];

$pdo->exec("CREATE TABLE IF NOT EXISTS _migrations (name VARCHAR(255) PRIMARY KEY, run_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("DELETE FROM _migrations");
echo "Cleared _migrations.\n";

$dir = __DIR__ . '/migrations';
$files = glob($dir . '/*.php');
sort($files);
foreach ($files as $file) {
    $name = basename($file);
    $m = include $file;
    if (!is_array($m) || !isset($m['up'])) continue;
    $sql = $m['up'];
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        if ($statement === '') continue;
        $pdo->exec($statement);
    }
    $pdo->prepare("INSERT IGNORE INTO _migrations (name) VALUES (?)")->execute([$name]);
    echo "Ran: $name\n";
}
echo "Done.\n";
