<?php
function p($m){echo $m."\n";}
$sqlitePath = __DIR__ . "/database/database.sqlite";
$mysqlDsn = "mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4";
$mysqlUser = 'root';
$mysqlPass = '';
try {
    $sqlite = new PDO('sqlite:' . $sqlitePath);
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $mysql = new PDO($mysqlDsn, $mysqlUser, $mysqlPass);
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    p('Migrating productos...');
    $stmt = $sqlite->query('SELECT * FROM productos');
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $inserted = 0;
    $updated = 0;
    foreach ($productos as $prod) {
        $existing = $mysql->prepare('SELECT id_producto FROM productos WHERE id_producto = ?');
        $existing->execute([$prod['id_producto']]);
        if ($existing->fetch()) {
            $update = $mysql->prepare('UPDATE productos SET codigo_barra = ?, nombre = ?, marca = ?, categoria = ?, talla = ?, color = ?, precio = ?, estatus = ?, created_at = ?, updated_at = ?, alto = ?, ancho = ?, descuento = ?, peso = ? WHERE id_producto = ?');
            $update->execute([
                $prod['codigo_barra'],
                $prod['nombre'],
                $prod['marca'],
                $prod['categoria'],
                $prod['talla'],
                $prod['color'],
                $prod['precio'],
                $prod['estatus'],
                $prod['created_at'],
                $prod['updated_at'],
                $prod['alto'] ?? null,
                $prod['ancho'] ?? null,
                $prod['descuento'] ?? 0,
                $prod['peso'] ?? null,
                $prod['id_producto']
            ]);
            $updated++;
        } else {
            $insert = $mysql->prepare('INSERT INTO productos (id_producto,codigo_barra,nombre,marca,categoria,talla,color,precio,estatus,created_at,updated_at,alto,ancho,descuento,peso) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $insert->execute([
                $prod['id_producto'],
                $prod['codigo_barra'],
                $prod['nombre'],
                $prod['marca'],
                $prod['categoria'],
                $prod['talla'],
                $prod['color'],
                $prod['precio'],
                $prod['estatus'],
                $prod['created_at'],
                $prod['updated_at'],
                $prod['alto'] ?? null,
                $prod['ancho'] ?? null,
                $prod['descuento'] ?? 0,
                $prod['peso'] ?? null
            ]);
            $inserted++;
        }
    }
    p("productos inserted=$inserted updated=$updated");

    p('Migrating inventario...');
    $stmt = $sqlite->query('SELECT * FROM inventario');
    $inv = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $inserted = 0;
    $updated = 0;
    foreach ($inv as $row) {
        $existing = $mysql->prepare('SELECT id FROM inventario WHERE producto_id = ?');
        $existing->execute([$row['producto_id']]);
        if ($existing->fetch()) {
            $update = $mysql->prepare('UPDATE inventario SET stock_actual = ?, stock_minimo = ?, ubicacion = ?, updated_at = ? WHERE producto_id = ?');
            $update->execute([
                $row['stock_actual'],
                0,
                null,
                $row['updated_at'],
                $row['producto_id']
            ]);
            $updated++;
        } else {
            $insert = $mysql->prepare('INSERT INTO inventario (id,producto_id,stock_actual,stock_minimo,ubicacion,updated_at) VALUES (?,?,?,?,?,?)');
            $insert->execute([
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
    p("inventario inserted=$inserted updated=$updated");

    p('Migrating detalle_inventario...');
    $stmt = $sqlite->query('SELECT * FROM detalle_inventario');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $inserted = 0;
    foreach ($rows as $row) {
        $existing = $mysql->prepare('SELECT id FROM detalle_inventario WHERE id = ?');
        $existing->execute([$row['id']]);
        if (!$existing->fetch()) {
            $insert = $mysql->prepare('INSERT INTO detalle_inventario (id,inventario_id,tipo_movimiento,referencia,observacion,fecha,cantidad_anterior,movimiento,cantidad_final) VALUES (?,?,?,?,?,?,?,?,?)');
            $insert->execute([
                $row['id'],
                $row['inventario_id'],
                $row['tipo_movimiento'],
                $row['referencia'],
                $row['observacion'],
                $row['fecha'],
                $row['cantidad_anterior'],
                $row['movimiento'],
                $row['cantidad_final']
            ]);
            $inserted++;
        }
    }
    p("detalle_inventario inserted=$inserted");

    p('Done.');
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
    exit(1);
}
