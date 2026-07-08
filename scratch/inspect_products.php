<?php
$db = new PDO('sqlite:' . realpath(__DIR__ . '/../database/database.sqlite'));
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$rows = $db->query('SELECT id_producto, codigo_barra, nombre, marca, categoria, talla, color, precio, estatus, created_at, updated_at FROM productos')->fetchAll(PDO::FETCH_ASSOC);
echo "SQLite productos rows: " . count($rows) . "\n";
foreach ($rows as $row) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
}
?>
