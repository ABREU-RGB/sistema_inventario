<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
foreach ($pdo->query('SHOW COLUMNS FROM productos') as $row) {
    echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Key'] . ' ' . $row['Default'] . "\n";
}
"\n";
foreach ($pdo->query('SHOW COLUMNS FROM inventario') as $row) {
    echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Key'] . ' ' . $row['Default'] . "\n";
}
?>
