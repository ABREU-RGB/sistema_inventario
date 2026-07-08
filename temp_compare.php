<?php
$sqlitePath = __DIR__ . "/database/database.sqlite";
$mysqlDsn = "mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4";
$mysqlUser = "root";
$mysqlPass = "";
try {
    $sqlite = new PDO('sqlite:' . $sqlitePath);
    $mysql = new PDO($mysqlDsn, $mysqlUser, $mysqlPass);
    $tables = ['productos','inventario','users'];
    foreach ($tables as $table) {
        $sqliteCount = $sqlite->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        $mysqlCount = $mysql->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "TABLE $table: sqlite=$sqliteCount mysql=$mysqlCount\n";
    }
    echo "\nSQLite products:\n";
    $rows = $sqlite->query('SELECT id_producto,codigo_barra,nombre,marca,categoria,precio,estatus,created_at,updated_at FROM productos LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo implode(' | ', $row) . "\n";
    }
    echo "\nMySQL products:\n";
    $rows = $mysql->query('SELECT id_producto,codigo_barra,nombre,marca,categoria,precio,estatus,created_at,updated_at FROM productos LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo implode(' | ', $row) . "\n";
    }
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
