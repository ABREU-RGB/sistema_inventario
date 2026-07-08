<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Inventario;
use App\Models\Tesoreria;
use Carbon\Carbon;

class Factura extends Model
{
    protected $table = 'facturas';
    public $timestamps = false;

    protected $fillable = [
        'cliente_id',
        'numero_factura',
        'tipo',
        'fecha',
        'subtotal',
        'impuesto',
        'descuento',
        'total',
        'estado',
        'metodo_pago',
        'banco'
    ];

    /**
     * Busca facturas paginadas uniendo con clientes.
     */
    public static function buscarFacturas($buscar = null, $porPagina = 10, $fecha_inicio = null, $fecha_fin = null)
    {
        $query = DB::table('facturas')
            ->join('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'facturas.*',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido',
                'clientes.cedula'
            );

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('facturas.numero_factura', 'like', "%{$buscar}%")
                  ->orWhere('clientes.nombre', 'like', "%{$buscar}%")
                  ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                  ->orWhere('clientes.cedula', 'like', "%{$buscar}%");
            });
        }

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('facturas.fecha', [$fecha_inicio, $fecha_fin]);
        }

        return $query->orderBy('facturas.id', 'desc')->paginate($porPagina);
    }

    /**
     * Obtiene una factura por su id junto con la info del cliente.
     */
    public static function obtenerPorId($id)
    {
        return DB::table('facturas')
            ->join('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'facturas.*',
                'facturas.metodo_pago',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido',
                'clientes.cedula',
                'clientes.email as cliente_email',
                'clientes.telefono as cliente_telefono',
                'clientes.direccion as cliente_direccion'
            )
            ->where('facturas.id', $id)
            ->first();
    }

    /**
     * Obtiene los detalles de una factura específica.
     */
    public static function obtenerDetalles($facturaId)
    {
        return DB::table('factura_detalles')
            ->join('productos', 'factura_detalles.producto_id', '=', 'productos.id_producto')
            ->select('factura_detalles.*', 'productos.nombre as producto_nombre', 'productos.codigo_barra', 'productos.precio as producto_precio')
            ->where('factura_detalles.factura_id', $facturaId)
            ->get();
    }

    /**
     * Registra una factura con sus detalles, descuenta inventario y registra el cobro en tesorería.
     */
    public static function crearFacturaConDetalles(array $data)
    {
        try {
            DB::beginTransaction();

            // 1. Generar número de factura único si no se provee o está vacío
            $numeroFactura = !empty(trim($data['numero_factura'] ?? ''))
                ? trim($data['numero_factura'])
                : 'FAC-' . Carbon::now()->format('ymdHis');

            // 2. Calcular totales en el servidor usando los detalles
            $subtotal = 0.00;
            $descuentoTotal = 0.00;
            foreach ($data['detalles'] as $detalle) {
                $cantidad = isset($detalle['cantidad']) ? (int) $detalle['cantidad'] : 0;
                $precioUnitario = isset($detalle['precio_unitario']) ? (float) $detalle['precio_unitario'] : 0.00;
                $descuentoDetalle = isset($detalle['descuento']) ? (float) $detalle['descuento'] : 0.00;

                $subtotal += $cantidad * $precioUnitario;
                $descuentoTotal += $descuentoDetalle;
            }

            $neto = max($subtotal - $descuentoTotal, 0.00);
            $impuesto = round($neto * 0.16, 2);
            $total = round($neto + $impuesto, 2);

            $facturaId = DB::table('facturas')->insertGetId([
                'cliente_id' => $data['cliente_id'],
                'numero_factura' => $numeroFactura,
                'tipo' => $data['tipo'], // 'contado' o 'credito'
                'metodo_pago' => $data['metodo_pago'] ?? null,
                'banco' => $data['banco'] ?? null,
                'fecha' => $data['fecha'] ?? Carbon::now()->toDateString(),
                'subtotal' => $subtotal,
                'impuesto' => $impuesto,
                'descuento' => $descuentoTotal,
                'total' => $total,
                'estado' => $data['estado'] ?? 'pendiente'
            ]);

            // 3. Procesar detalles
            foreach ($data['detalles'] as $detalle) {
                // Verificar si hay stock disponible
                $inv = DB::table('inventario')->where('producto_id', $detalle['producto_id'])->first();
                if (!$inv || $inv->stock_actual < $detalle['cantidad']) {
                    $productoNombre = DB::table('productos')->where('id_producto', $detalle['producto_id'])->value('nombre');
                    throw new \Exception("Stock insuficiente para el producto: {$productoNombre}. Disponible: " . ($inv ? $inv->stock_actual : 0));
                }

                // Calcular subtotal del detalle en el servidor
                $cantidadDetalle = isset($detalle['cantidad']) ? (int) $detalle['cantidad'] : 0;
                $precioDetalle = isset($detalle['precio_unitario']) ? (float) $detalle['precio_unitario'] : 0.00;
                $descuentoDetalle = isset($detalle['descuento']) ? (float) $detalle['descuento'] : 0.00;
                $subtotalDetalle = max(($cantidadDetalle * $precioDetalle) - $descuentoDetalle, 0.00);

                // Insertar detalle
                DB::table('factura_detalles')->insert([
                    'factura_id' => $facturaId,
                    'producto_id' => $detalle['producto_id'],
                    'cantidad' => $cantidadDetalle,
                    'precio_unitario' => $precioDetalle,
                    'descuento' => $descuentoDetalle,
                    'subtotal' => $subtotalDetalle
                ]);

                // Descontar inventario y registrar movimiento
                Inventario::registrarMovimiento(
                    $detalle['producto_id'],
                    $detalle['cantidad'],
                    'salida',
                    "Factura #{$numeroFactura}",
                    "Venta en factura #{$numeroFactura}",
                    $data['fecha'] ?? null
                );
            }

            // 4. Si la factura es de contado o está pagada, registrar movimiento de ingreso en tesorería
            if ($data['tipo'] === 'contado' || ($data['estado'] ?? '') === 'pagada') {
                 Tesoreria::registrarMovimiento(
                    "Cobro Factura #{$numeroFactura}",
                    'ingreso',
                    $total,
                    $data['fecha'] ?? null,
                    $facturaId,
                    $data['metodo_pago'] ?? 'efectivo',
                    "Ingreso por pago de factura de venta #{$numeroFactura}",
                    $data['banco'] ?? null
                );
                
                // Actualizar estado a pagada si era de contado
                DB::table('facturas')->where('id', $facturaId)->update(['estado' => 'pagada']);
            }

            DB::commit();
            return [true, 'Factura creada exitosamente.', $facturaId];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, $e->getMessage(), null];
        }
    }

    /**
     * Anula una factura: devuelve productos al inventario y reversa el movimiento en tesorería.
     */
    public static function anularFactura($id)
    {
        try {
            DB::beginTransaction();

            $factura = DB::table('facturas')->where('id', $id)->first();

            if (!$factura) {
                throw new \Exception("La factura no existe.");
            }

            if ($factura->estado === 'anulada') {
                throw new \Exception("La factura ya se encuentra anulada.");
            }

            // 1. Marcar factura como anulada
            DB::table('facturas')->where('id', $id)->update(['estado' => 'anulada']);

            // 2. Devolver stock al inventario
            $detalles = DB::table('factura_detalles')->where('factura_id', $id)->get();
            foreach ($detalles as $detalle) {
                Inventario::registrarMovimiento(
                    $detalle->producto_id,
                    $detalle->cantidad,
                    'entrada',
                    "Anulación Factura #{$factura->numero_factura}",
                    "Devolución de stock por anulación de factura #{$factura->numero_factura}"
                );
            }

            // 3. Reversar cobro en tesorería si fue pagada
            if ($factura->estado === 'pagada' || $factura->tipo === 'contado') {
                Tesoreria::registrarMovimiento(
                    "Anulación Factura #{$factura->numero_factura}",
                    'egreso',
                    $factura->total,
                    Carbon::now()->toDateString(),
                    $id,
                    'efectivo',
                    "Reversión de cobro por anulación de factura #{$factura->numero_factura}"
                );
            }

            DB::commit();
            return [true, 'Factura anulada correctamente.'];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, $e->getMessage()];
        }
    }

    /**
     * Obtiene los datos para el reporte de facturas (Query Builder).
     */
    public static function reporte($fecha_inicio = null, $fecha_fin = null)
    {
        $query = DB::table('facturas')
            ->join('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'facturas.*',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido',
                'clientes.cedula'
            );

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('facturas.fecha', [$fecha_inicio, $fecha_fin]);
        }

        return $query->orderBy('facturas.id', 'desc')->get();
    }
}
