<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'codigo_barra' => '750200000001',
                'nombre' => 'iPhone 14 Pro Max',
                'marca' => 'Apple',
                'categoria' => 'Teléfonos',
                'talla' => 'N/A',
                'color' => 'Gris Espacial',
                'precio' => 1299.00,
                'estatus' => 1,
                'stock_inicial' => 10,
                'stock_minimo' => 3,
                'ubicacion' => 'Almacén Central'
            ],
            [
                'codigo_barra' => '750200000002',
                'nombre' => 'Galaxy S23 Ultra',
                'marca' => 'Samsung',
                'categoria' => 'Teléfonos',
                'talla' => 'N/A',
                'color' => 'Negro',
                'precio' => 1199.00,
                'estatus' => 1,
                'stock_inicial' => 8,
                'stock_minimo' => 2,
                'ubicacion' => 'Almacén Central'
            ],
            [
                'codigo_barra' => '750200000003',
                'nombre' => 'MacBook Pro 14',
                'marca' => 'Apple',
                'categoria' => 'Laptops',
                'talla' => '14',
                'color' => 'Gris',
                'precio' => 1999.00,
                'estatus' => 1,
                'stock_inicial' => 5,
                'stock_minimo' => 2,
                'ubicacion' => 'Almacén Central'
            ],
            [
                'codigo_barra' => '750200000004',
                'nombre' => 'Dell XPS 13',
                'marca' => 'Dell',
                'categoria' => 'Laptops',
                'talla' => '13',
                'color' => 'Plata',
                'precio' => 1599.00,
                'estatus' => 1,
                'stock_inicial' => 6,
                'stock_minimo' => 2,
                'ubicacion' => 'Almacén Central'
            ],
            [
                'codigo_barra' => '750200000005',
                'nombre' => 'HP Pavilion Desktop',
                'marca' => 'HP',
                'categoria' => 'PC',
                'talla' => 'Tower',
                'color' => 'Negro',
                'precio' => 899.00,
                'estatus' => 1,
                'stock_inicial' => 4,
                'stock_minimo' => 1,
                'ubicacion' => 'Almacén Central'
            ],
            [
                'codigo_barra' => '750200000006',
                'nombre' => 'Lenovo ThinkCentre',
                'marca' => 'Lenovo',
                'categoria' => 'PC',
                'talla' => 'Tower',
                'color' => 'Gris',
                'precio' => 949.00,
                'estatus' => 1,
                'stock_inicial' => 3,
                'stock_minimo' => 1,
                'ubicacion' => 'Almacén Central'
            ],
        ];

        foreach ($productos as $producto) {
            if (!DB::table('productos')->where('codigo_barra', $producto['codigo_barra'])->exists()) {
                Producto::crear($producto);
            }
        }
    }
}
