<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$tables = [];
foreach ($pdo->query('SHOW TABLES') as $row) {
    $tables[] = $row[0];
}
echo "TABLES:\n";
echo implode("\n", $tables);
echo "\n\n";
if (in_array('users', $tables)) {
    echo "USERS COLUMNS:\n";
    foreach ($pdo->query("SHOW COLUMNS FROM users") as $row) {
        echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Default'] . "\n";
    }
}
if (in_array('clientes', $tables)) {
    echo "\nCLIENTES COLUMNS:\n";
    foreach ($pdo->query("SHOW COLUMNS FROM clientes") as $row) {
        echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Default'] . "\n";
    }
}
