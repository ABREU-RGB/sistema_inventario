<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'codigo_barra',
        'nombre',
        'marca',
        'categoria',
        'talla',
        'color',
        'precio',
        'estatus',
    ];

    /**
     * Busca productos paginados por coincidencia en nombre, código de barra, marca o categoría.
     */
    public static function buscarProductos($buscar = null, $porPagina = 10)
    {
        $query = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select('productos.*', 'inventario.stock_actual', 'inventario.stock_minimo', 'inventario.ubicacion');

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('productos.nombre', 'like', "%{$buscar}%")
                  ->orWhere('productos.codigo_barra', 'like', "%{$buscar}%")
                  ->orWhere('productos.marca', 'like', "%{$buscar}%")
                  ->orWhere('productos.categoria', 'like', "%{$buscar}%");
            });
        }

        return $query->orderBy('productos.id_producto', 'desc')->paginate($porPagina);
    }

    /**
     * Obtiene un producto por su id.
     */
    public static function obtenerPorId($id)
    {
        return DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select('productos.*', 'inventario.stock_actual', 'inventario.stock_minimo', 'inventario.ubicacion')
            ->where('productos.id_producto', $id)
            ->first();
    }

    /**
     * Inserta un nuevo producto y crea automáticamente su registro en la tabla inventario.
     */
    public static function crear($data)
    {
        try {
            DB::beginTransaction();

            $codigoBarra = $data['codigo_barra'] ?? null;
            if (empty($codigoBarra)) {
                $codigoBarra = self::generarCodigoBarraUnico();
            }

            $idProducto = DB::table('productos')->insertGetId([
                'codigo_barra' => $codigoBarra,
                'nombre' => $data['nombre'],
                'marca' => $data['marca'],
                'categoria' => $data['categoria'],
                'talla' => !empty($data['talla']) ? $data['talla'] : null,
                'color' => !empty($data['color']) ? $data['color'] : null,
                'precio' => $data['precio'],
                'estatus' => $data['estatus'] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            // Inicializar el inventario del producto
            DB::table('inventario')->insert([
                'producto_id' => $idProducto,
                'stock_actual' => isset($data['stock_inicial']) ? (int) $data['stock_inicial'] : 1,
                'stock_minimo' => isset($data['stock_minimo']) ? (int) $data['stock_minimo'] : 0,
                'ubicacion' => isset($data['ubicacion']) ? $data['ubicacion'] : 'Almacén Principal',
                'updated_at' => Carbon::now()
            ]);

            DB::commit();
            return $idProducto;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Actualiza un producto existente.
     */
    public static function actualizar($id, $data)
    {
        try {
            DB::beginTransaction();

            $codigoBarra = $data['codigo_barra'] ?? null;
            if (empty($codigoBarra)) {
                $codigoBarra = self::generarCodigoBarraUnico();
            }

            DB::table('productos')->where('id_producto', $id)->update([
                'codigo_barra' => $codigoBarra,
                'nombre' => $data['nombre'],
                'marca' => $data['marca'],
                'categoria' => $data['categoria'],
                'talla' => !empty($data['talla']) ? $data['talla'] : null,
                'color' => !empty($data['color']) ? $data['color'] : null,
                'precio' => $data['precio'],
                'estatus' => $data['estatus'] ?? 1,
                'updated_at' => Carbon::now()
            ]);

            // Actualizar o insertar en inventario
            DB::table('inventario')->updateOrInsert(
                ['producto_id' => $id],
                [
                    'stock_actual' => isset($data['stock_actual']) ? (int) $data['stock_actual'] : 0,
                    'stock_minimo' => isset($data['stock_minimo']) ? (int) $data['stock_minimo'] : 0,
                    'ubicacion' => isset($data['ubicacion']) ? $data['ubicacion'] : 'Almacén Principal',
                    'updated_at' => Carbon::now()
                ]
            );

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Genera un código de barra único de 12 dígitos comenzando con 750.
     */
    public static function generarCodigoBarraUnico()
    {
        do {
            $codigo = '750' . str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
        } while (DB::table('productos')->where('codigo_barra', $codigo)->exists());

        return $codigo;
    }

    /**
     * Elimina un producto.
     */
    public static function eliminar($id)
    {
        return DB::table('productos')->where('id_producto', $id)->delete();
    }

    /**
     * Obtiene los datos para el reporte de productos (Query Builder).
     */
    public static function reporte($buscar = null)
    {
        $query = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select(
                'productos.*',
                'inventario.stock_actual',
                'inventario.stock_minimo',
                'inventario.ubicacion'
            );

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('productos.nombre', 'like', "%{$buscar}%")
                  ->orWhere('productos.codigo_barra', 'like', "%{$buscar}%")
                  ->orWhere('productos.marca', 'like', "%{$buscar}%")
                  ->orWhere('productos.categoria', 'like', "%{$buscar}%");
            });
        }

        return $query->orderBy('productos.id_producto', 'desc')->get();
    }
}
