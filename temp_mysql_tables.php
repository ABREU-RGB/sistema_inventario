<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4", "root", "");
    $res = $pdo->query("SHOW TABLES");
    foreach ($res as $row) {
        echo $row[0] . "\n";
    }
} catch (PDOException $e) {
    echo "error: " . $e->getMessage() . "\n";
}
