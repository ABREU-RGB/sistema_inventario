<?php
$db = new PDO('sqlite:' . realpath(__DIR__ . '/../database/database.sqlite'));
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "SQLite productos schema:\n";
foreach ($db->query('PRAGMA table_info(productos)') as $row) {
    echo implode('|', $row) . "\n";
}
echo "\nSQLite inventario schema:\n";
foreach ($db->query('PRAGMA table_info(inventario)') as $row) {
    echo implode('|', $row) . "\n";
}
$mysql = new PDO('mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4', 'root', '');
$mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "\nMySQL productos schema:\n";
foreach ($mysql->query('SHOW CREATE TABLE productos') as $row) {
    echo $row['Table'] . "\n" . $row['Create Table'] . "\n";
}
echo "\nMySQL inventario schema:\n";
foreach ($mysql->query('SHOW CREATE TABLE inventario') as $row) {
    echo $row['Table'] . "\n" . $row['Create Table'] . "\n";
}
?>
