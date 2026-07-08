<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        'peso',
        'color',
        'precio',
        'estatus',
    ];

    /**
     * Busca productos paginados por coincidencia en nombre, código de barra, marca o categoría.
     */
    protected static function getProductoSelectColumns()
    {
        $columns = ['productos.*', 'inventario.stock_actual'];

        if (!Schema::hasColumn('productos', 'alto')) {
            $columns[] = DB::raw('NULL as alto');
        }
        if (!Schema::hasColumn('productos', 'ancho')) {
            $columns[] = DB::raw('NULL as ancho');
        }
        if (!Schema::hasColumn('productos', 'descuento')) {
            $columns[] = DB::raw('0 as descuento');
        }

        return $columns;
    }

    public static function buscarProductos($buscar = null, $porPagina = 10)
    {
        $query = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select(self::getProductoSelectColumns());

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
            ->select(self::getProductoSelectColumns())
            ->where('productos.id_producto', $id)
            ->first();
    }

    /**
     * Inserta un nuevo producto y crea automáticamente su registro en la tabla inventario.
     */
    protected static function getPersistProductoData(array $data, bool $includeTimestamps = true)
    {
        $codigoBarra = $data['codigo_barra'] ?? null;
        if (empty($codigoBarra)) {
            $codigoBarra = self::generarCodigoBarraUnico();
        }

        $tieneMedidas = !empty($data['tiene_medidas']) || !empty($data['tiene_talla']);

        $persistData = [
            'codigo_barra' => $codigoBarra,
            'nombre' => $data['nombre'],
            'marca' => $data['marca'],
            'categoria' => $data['categoria'],
            'talla' => ($tieneMedidas && !empty($data['talla'])) ? $data['talla'] : '',
            'color' => ($tieneMedidas && !empty($data['color'])) ? $data['color'] : '',
            'precio' => $data['precio'],
            'estatus' => $data['estatus'] ?? 1,
        ];

        if (Schema::hasColumn('productos', 'peso')) {
            $persistData['peso'] = ($tieneMedidas && !empty($data['peso'])) ? $data['peso'] : null;
        }
        if (Schema::hasColumn('productos', 'alto')) {
            $persistData['alto'] = ($tieneMedidas && !empty($data['alto'])) ? $data['alto'] : null;
        }
        if (Schema::hasColumn('productos', 'ancho')) {
            $persistData['ancho'] = ($tieneMedidas && !empty($data['ancho'])) ? $data['ancho'] : null;
        }
        if (Schema::hasColumn('productos', 'descuento')) {
            $persistData['descuento'] = $data['descuento'] ?? 0.00;
        }

        if ($includeTimestamps) {
            $persistData['created_at'] = Carbon::now();
            $persistData['updated_at'] = Carbon::now();
        }

        return $persistData;
    }

    public static function crear($data)
    {
        try {
            DB::beginTransaction();

            $persistData = self::getPersistProductoData($data);

            $idProducto = DB::table('productos')->insertGetId($persistData);

            // Inicializar el inventario del producto
            DB::table('inventario')->insert([
                'producto_id' => $idProducto,
                'stock_actual' => isset($data['stock_inicial']) ? (int) $data['stock_inicial'] : 1,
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

            $persistData = self::getPersistProductoData($data, false);
            $persistData['updated_at'] = Carbon::now();

            DB::table('productos')->where('id_producto', $id)->update($persistData);

            // Actualizar o insertar en inventario
            DB::table('inventario')->updateOrInsert(
                ['producto_id' => $id],
                [
                    'stock_actual' => isset($data['stock_actual']) ? (int) $data['stock_actual'] : 0,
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
     * Elimina un producto de forma lógica.
     * El registro permanece en la base de datos con estatus = 0.
     */
    public static function eliminar($id)
    {
        return DB::table('productos')->where('id_producto', $id)->update([
            'estatus' => 0,
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Obtiene los datos para el reporte de productos (Query Builder).
     */
    public static function reporte($buscar = null)
    {
        $query = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select(self::getProductoSelectColumns())
            ->where('productos.estatus', '>', 0);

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
