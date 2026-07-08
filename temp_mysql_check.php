<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname=laravel;charset=utf8mb4", "root", "");
    echo "ok\n";
    $res = $pdo->query("SHOW DATABASES LIKE 'laravel'");
    foreach ($res as $row) {
        echo implode(' | ', $row) . "\n";
    }
} catch (PDOException $e) {
    echo "error: " . $e->getMessage() . "\n";
}
