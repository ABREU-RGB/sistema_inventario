<?php
$mysql=new PDO('mysql:host=127.0.0.1;port=3306;dbname=crudlibreria;charset=utf8mb4','root','');
$mysql->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
echo "MySQL productos rows:\n";
foreach($mysql->query('SELECT id_producto, codigo_barra, nombre, marca, categoria, talla, color, precio, estatus FROM productos ORDER BY id_producto') as $row) {
    echo implode(' | ', array_map(function($v){ return $v===null?'NULL':$v; }, $row)) . "\n";
}
echo "---\nMySQL inventario rows:\n";
foreach($mysql->query('SELECT id, producto_id, stock_actual, stock_minimo, ubicacion, updated_at FROM inventario ORDER BY id') as $row) {
    echo implode(' | ', array_map(function($v){ return $v===null?'NULL':$v; }, $row)) . "\n";
}
?>
