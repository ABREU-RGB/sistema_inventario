<?php
$path = __DIR__ . "/database/database.sqlite";
if (!file_exists($path)) { echo "MISSING_SQLITE\n"; exit(0); }
$pdo = new PDO('sqlite:' . $path);
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%';")->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    echo "$table: $count\n";
}
