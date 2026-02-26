<?php

declare(strict_types=1);

$bootstrap = require __DIR__ . '/bootstrap.php';
$pdo = $bootstrap['pdo'];

$pdo->exec("CREATE TABLE IF NOT EXISTS _migrations (name VARCHAR(255) PRIMARY KEY, run_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

$dir = __DIR__ . '/migrations';
$files = glob($dir . '/*.php');
sort($files);

$direction = $argv[1] ?? 'up';
if ($direction === 'down') {
    $files = array_reverse($files);
}

foreach ($files as $file) {
    $name = basename($file);
    $m = include $file;
    if (!is_array($m) || !isset($m[$direction])) continue;

    if ($direction === 'up') {
        $run = $pdo->query("SELECT 1 FROM _migrations WHERE name = " . $pdo->quote($name))->fetch();
        if ($run) continue;
    } else {
        $run = $pdo->query("SELECT 1 FROM _migrations WHERE name = " . $pdo->quote($name))->fetch();
        if (!$run) continue;
    }

    $sql = $m[$direction];
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        if ($statement === '') continue;
        $pdo->exec($statement);
    }

    if ($direction === 'up') {
        $pdo->prepare("INSERT INTO _migrations (name) VALUES (?)")->execute([$name]);
    } else {
        $pdo->prepare("DELETE FROM _migrations WHERE name = ?")->execute([$name]);
    }
    echo ($direction === 'up' ? 'Ran: ' : 'Rolled back: ') . $name . "\n";
}

echo "Done.\n";
