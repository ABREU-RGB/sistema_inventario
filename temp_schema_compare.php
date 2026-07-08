<?php
$sqlitePath = __DIR__ . "/database/database.sqlite";
$mysqlDsn = "mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4";
try {
    $sqlite = new PDO('sqlite:' . $sqlitePath);
    $mysql = new PDO($mysqlDsn, 'root', '');
    echo "--- SQLITE productos ---\n";
    $rows = $sqlite->query("PRAGMA table_info(productos)")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo $row['cid'].' '.$row['name'].' '.$row['type'].' '.$row['notnull'].' '.$row['dflt_value'].' '.$row['pk'].'\n';
    }
    echo "--- SQLITE inventario ---\n";
    $rows = $sqlite->query("PRAGMA table_info(inventario)")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo $row['cid'].' '.$row['name'].' '.$row['type'].' '.$row['notnull'].' '.$row['dflt_value'].' '.$row['pk'].'\n';
    }
    echo "--- MYSQL productos ---\n";
    $rows = $mysql->query("DESCRIBE productos")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo $row['Field'].' '.$row['Type'].' '.$row['Null'].' '.$row['Key'].' '.$row['Default'].' '.$row['Extra'].'\n';
    }
    echo "--- MYSQL inventario ---\n";
    $rows = $mysql->query("DESCRIBE inventario")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo $row['Field'].' '.$row['Type'].' '.$row['Null'].' '.$row['Key'].' '.$row['Default'].' '.$row['Extra'].'\n';
    }
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
