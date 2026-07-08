<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$clientes = App\Models\Cliente::buscarClientes(null, 1);
$item = $clientes->items()[0] ?? null;
if (!$item) {
    echo "No items returned\n";
    exit(0);
}
print_r(array_keys(get_object_vars($item)));
print_r($item);
