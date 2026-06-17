<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=crudlibreria;charset=utf8mb4', 'root', '');
    $pdo->exec('DROP TABLE IF EXISTS detalle_alquiler_vehiculo');
    echo "dropped\n";
} catch (PDOException $e) {
    echo "error: " . $e->getMessage() . "\n";
    exit(1);
}
