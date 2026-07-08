<?php
require __DIR__.'/vendor/autoload.php';
$pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
$rows = $pdo->query('PRAGMA table_info(inventario)')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo $row['cid'].' '.$row['name'].' '.$row['type']."\n";
}
