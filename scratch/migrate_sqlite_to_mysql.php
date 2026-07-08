<?php

function logMessage(string $message): void
{
    echo $message . PHP_EOL;
}

$sqlitePath = realpath(__DIR__ . '/../database/database.sqlite');
$mysqlDsn = 'mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4';
$mysqlUser = 'root';
$mysqlPass = '';

try {
    if (!file_exists($sqlitePath)) {
        throw new RuntimeException('SQLite database file not found: ' . $sqlitePath);
    }

    $sqlite = new PDO('sqlite:' . $sqlitePath);
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $mysql = new PDO($mysqlDsn, $mysqlUser, $mysqlPass);
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    logMessage('Connected to SQLite and MySQL.');

    $mysql->beginTransaction();

    logMessage('Migrating productos...');
    $productos = $sqlite->query('SELECT * FROM productos')->fetchAll(PDO::FETCH_ASSOC);
    $inserted = 0;
    $updated = 0;

    $selectProducto = $mysql->prepare('SELECT id_producto FROM productos WHERE id_producto = ?');
    $insertProducto = $mysql->prepare('INSERT INTO productos (id_producto, codigo_barra, nombre, marca, categoria, talla, color, precio, estatus, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $updateProducto = $mysql->prepare('UPDATE productos SET codigo_barra = ?, nombre = ?, marca = ?, categoria = ?, talla = ?, color = ?, precio = ?, estatus = ?, created_at = ?, updated_at = ? WHERE id_producto = ?');

    foreach ($productos as $prod) {
        $selectProducto->execute([$prod['id_producto']]);
        if ($selectProducto->fetch()) {
            $updateProducto->execute([
                $prod['codigo_barra'],
                $prod['nombre'],
                $prod['marca'],
                $prod['categoria'],
                $prod['talla'] ?? '',
                $prod['color'] ?? '',
                $prod['precio'],
                $prod['estatus'],
                $prod['created_at'],
                $prod['updated_at'],
                $prod['id_producto']
            ]);
            $updated++;
        } else {
            $insertProducto->execute([
                $prod['id_producto'],
                $prod['codigo_barra'],
                $prod['nombre'],
                $prod['marca'],
                $prod['categoria'],
                $prod['talla'] ?? '',
                $prod['color'] ?? '',
                $prod['precio'],
                $prod['estatus'],
                $prod['created_at'],
                $prod['updated_at']
            ]);
            $inserted++;
        }
    }
    logMessage("productos inserted=$inserted updated=$updated");

    logMessage('Migrating inventario...');
    $inventarios = $sqlite->query('SELECT * FROM inventario')->fetchAll(PDO::FETCH_ASSOC);
    $inserted = 0;
    $updated = 0;

    $selectInventario = $mysql->prepare('SELECT id FROM inventario WHERE producto_id = ?');
    $insertInventario = $mysql->prepare('INSERT INTO inventario (id, producto_id, stock_actual, stock_minimo, ubicacion, updated_at) VALUES (?, ?, ?, ?, ?, ?)');
    $updateInventario = $mysql->prepare('UPDATE inventario SET stock_actual = ?, stock_minimo = ?, ubicacion = ?, updated_at = ? WHERE producto_id = ?');

    foreach ($inventarios as $row) {
        $selectInventario->execute([$row['producto_id']]);
        if ($selectInventario->fetch()) {
            $updateInventario->execute([
                $row['stock_actual'],
                0,
                null,
                $row['updated_at'],
                $row['producto_id']
            ]);
            $updated++;
        } else {
            $insertInventario->execute([
                $row['id'],
                $row['producto_id'],
                $row['stock_actual'],
                0,
                null,
                $row['updated_at']
            ]);
            $inserted++;
        }
    }
    logMessage("inventario inserted=$inserted updated=$updated");

    logMessage('Migrating detalle_inventario...');
    $detalles = $sqlite->query('SELECT * FROM detalle_inventario')->fetchAll(PDO::FETCH_ASSOC);
    $inserted = 0;

    $selectDetalle = $mysql->prepare('SELECT id FROM detalle_inventario WHERE id = ?');
    $insertDetalle = $mysql->prepare('INSERT INTO detalle_inventario (id, inventario_id, tipo_movimiento, referencia, observacion, fecha, cantidad_anterior, movimiento, cantidad_final) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');

    foreach ($detalles as $detalle) {
        $selectDetalle->execute([$detalle['id']]);
        if (!$selectDetalle->fetch()) {
            $insertDetalle->execute([
                $detalle['id'],
                $detalle['inventario_id'],
                $detalle['tipo_movimiento'],
                $detalle['referencia'],
                $detalle['observacion'],
                $detalle['fecha'],
                $detalle['cantidad_anterior'],
                $detalle['movimiento'],
                $detalle['cantidad_final']
            ]);
            $inserted++;
        }
    }
    logMessage("detalle_inventario inserted=$inserted");

    $mysql->commit();
    logMessage('Migration completed successfully.');
} catch (Throwable $e) {
    if (isset($mysql) && $mysql->inTransaction()) {
        $mysql->rollBack();
    }
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
    exit(1);
}
