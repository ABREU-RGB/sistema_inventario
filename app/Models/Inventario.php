<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class Inventario extends Model
{
    protected $table = 'inventario';
    public $timestamps = false; // Solo tiene updated_at

    protected $fillable = [
        'producto_id',
        'stock_actual',
        'updated_at'
    ];

    /**
     * Lista y busca inventarios cruzando con la tabla productos.
     */
    public static function buscarInventarios($buscar = null, $porPagina = 10)
    {
        self::sincronizarInventario();

        $stockMinimoField = Schema::hasColumn('inventario', 'stock_minimo')
            ? 'inventario.stock_minimo'
            : DB::raw('0 as stock_minimo');
        $ubicacionField = Schema::hasColumn('inventario', 'ubicacion')
            ? 'inventario.ubicacion'
            : DB::raw("'' as ubicacion");

        $query = DB::table('inventario')
            ->join('productos', 'inventario.producto_id', '=', 'productos.id_producto')
            ->select(
                'inventario.id',
                'inventario.producto_id',
                'inventario.stock_actual',
                $stockMinimoField,
                $ubicacionField,
                'inventario.updated_at',
                'productos.nombre as producto_nombre',
                'productos.codigo_barra',
                'productos.precio'
            );

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('productos.nombre', 'like', "%{$buscar}%")
                  ->orWhere('productos.codigo_barra', 'like', "%{$buscar}%");
            });
        }

        return $query->orderBy('inventario.id', 'desc')->paginate($porPagina);
    }

    /**
     * Sincroniza los productos activos que no tienen un registro en inventario.
     */
    public static function sincronizarInventario()
    {
        $productosSinInventario = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->whereNull('inventario.id')
            ->where('productos.estatus', 1)
            ->select('productos.id_producto')
            ->get();

        if ($productosSinInventario->isEmpty()) {
            return;
        }

        $now = Carbon::now();
        $insertData = [];

        foreach ($productosSinInventario as $producto) {
            $insertData[] = [
                'producto_id' => $producto->id_producto,
                'stock_actual' => 0,
                'updated_at' => $now
            ];
        }

        DB::table('inventario')->insert($insertData);
    }

    /**
     * Registra un movimiento de stock (entrada/salida) y actualiza la tabla de inventario.
     */
    public static function registrarMovimiento($productoId, $cantidad, $tipoMovimiento, $referencia = null, $observacion = null, $fecha = null)
    {
        try {
            DB::beginTransaction();

            $inv = DB::table('inventario')->where('producto_id', $productoId)->first();

            if (!$inv) {
                // Por seguridad, si por alguna razón no existe, lo creamos
                $invId = DB::table('inventario')->insertGetId([
                    'producto_id' => $productoId,
                    'stock_actual' => 0,
                    'updated_at' => Carbon::now()
                ]);
                $inv = DB::table('inventario')->where('id', $invId)->first();
            }

            $cantidadAnterior = $inv->stock_actual;
            $movimiento = (int) $cantidad;

            if ($tipoMovimiento === 'entrada') {
                $cantidadFinal = $cantidadAnterior + $movimiento;
            } elseif ($tipoMovimiento === 'salida') {
                $cantidadFinal = $cantidadAnterior - $movimiento;
            } else {
                throw new \Exception("Tipo de movimiento inválido: {$tipoMovimiento}");
            }

            // Actualizar tabla inventario
            DB::table('inventario')->where('id', $inv->id)->update([
                'stock_actual' => $cantidadFinal,
                'updated_at' => Carbon::now()
            ]);

            // Registrar en detalle_inventario
            DB::table('detalle_inventario')->insert([
                'inventario_id' => $inv->id,
                'tipo_movimiento' => $tipoMovimiento,
                'referencia' => $referencia,
                'observacion' => $observacion,
                'fecha' => $fecha ?? Carbon::now()->toDateString(),
                'cantidad_anterior' => $cantidadAnterior,
                'movimiento' => $movimiento,
                'cantidad_final' => $cantidadFinal
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene el historial de movimientos de un producto.
     */
    public static function obtenerHistorial($inventarioId)
    {
        return DB::table('detalle_inventario')
            ->where('inventario_id', $inventarioId)
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Obtiene los datos para el reporte de inventario (Query Builder).
     */
    public static function reporte($buscar = null)
    {
        self::sincronizarInventario();

        $stockMinimoField = Schema::hasColumn('inventario', 'stock_minimo')
            ? 'inventario.stock_minimo'
            : DB::raw('0 as stock_minimo');
        $ubicacionField = Schema::hasColumn('inventario', 'ubicacion')
            ? 'inventario.ubicacion'
            : DB::raw("'' as ubicacion");

        $query = DB::table('inventario')
            ->join('productos', 'inventario.producto_id', '=', 'productos.id_producto')
            ->select(
                'inventario.id',
                'inventario.producto_id',
                'inventario.stock_actual',
                $stockMinimoField,
                $ubicacionField,
                'inventario.updated_at',
                'productos.nombre as producto_nombre',
                'productos.codigo_barra',
                'productos.precio',
                'productos.marca',
                'productos.categoria'
            );

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('productos.nombre', 'like', "%{$buscar}%")
                  ->orWhere('productos.codigo_barra', 'like', "%{$buscar}%");
            });
        }

        return $query->orderBy('inventario.id', 'desc')->get();
    }
}
