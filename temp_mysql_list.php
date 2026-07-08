<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;charset=utf8mb4", "root", "");
    $res = $pdo->query("SHOW DATABASES");
    foreach ($res as $row) {
        echo $row[0] . "\n";
    }
} catch (PDOException $e) {
    echo "error: " . $e->getMessage() . "\n";
}
