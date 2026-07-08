<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $existing = [];
    foreach ($pdo->query("SHOW COLUMNS FROM productos") as $row) {
        $existing[$row['Field']] = true;
    }

    $commands = [];
    if (!isset($existing['peso'])) {
        $commands[] = "ALTER TABLE productos ADD COLUMN peso VARCHAR(20) NULL AFTER talla";
    }
    if (!isset($existing['alto'])) {
        $commands[] = "ALTER TABLE productos ADD COLUMN alto DECIMAL(10,2) NULL AFTER color";
    }
    if (!isset($existing['ancho'])) {
        $commands[] = "ALTER TABLE productos ADD COLUMN ancho DECIMAL(10,2) NULL AFTER alto";
    }
    if (!isset($existing['descuento'])) {
        $commands[] = "ALTER TABLE productos ADD COLUMN descuento DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER ancho";
    }

    foreach ($commands as $cmd) {
        echo "Executing: $cmd\n";
        $pdo->exec($cmd);
    }

    echo "Schema fix complete.\n";
    echo "Current columns:\n";
    foreach ($pdo->query("SHOW COLUMNS FROM productos") as $row) {
        echo $row['Field'] . ' ' . $row['Type'] . ' ' . $row['Null'] . ' ' . $row['Default'] . "\n";
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
    exit(1);
}
?>
