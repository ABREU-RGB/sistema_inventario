<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Tesoreria extends Model
{
    protected $table = 'tesoreria';
    public $timestamps = false;

    protected $fillable = [
        'concepto',
        'tipo',
        'monto',
        'fecha'
    ];

    /**
     * Obtiene el saldo o balance actual de la tesorería.
     * Se basa en el saldo_final de la última transacción registrada en detalle_tesoreria.
     */
    public static function obtenerBalance()
    {
        $ultimoMovimiento = DB::table('detalle_tesoreria')->orderBy('id', 'desc')->first();
        return $ultimoMovimiento ? (float) $ultimoMovimiento->saldo_final : 0.00;
    }

    /**
     * Busca y pagina los movimientos de tesorería (unidos con detalle_tesoreria).
     */
    public static function buscarMovimientos($buscar = null, $porPagina = 5, $fecha_inicio = null, $fecha_fin = null, $banco = null)
    {
        $query = DB::table('detalle_tesoreria')
            ->join('tesoreria', 'detalle_tesoreria.tesoreria_id', '=', 'tesoreria.id')
            ->leftJoin('facturas', 'detalle_tesoreria.factura_id', '=', 'facturas.id')
            ->leftJoin('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'detalle_tesoreria.*',
                'tesoreria.concepto',
                'tesoreria.tipo as tesoreria_tipo',
                'facturas.numero_factura',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido',
                'clientes.cedula as cliente_cedula'
            );

        if ($banco) {
            if ($banco === 'Caja General') {
                $query->where(function ($q) {
                    $q->whereNull('detalle_tesoreria.banco')
                      ->orWhere('detalle_tesoreria.banco', '');
                });
            } else {
                $query->where('detalle_tesoreria.banco', $banco);
            }
        }

        if ($buscar) {
             $query->where(function ($q) use ($buscar) {
                $q->where('tesoreria.concepto', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.metodo_pago', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.descripcion', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.referencia_bancaria', 'like', "%{$buscar}%")
                  ->orWhere('facturas.numero_factura', 'like', "%{$buscar}%")
                  ->orWhere('clientes.nombre', 'like', "%{$buscar}%")
                  ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                  ->orWhere('clientes.cedula', 'like', "%{$buscar}%");
            });
        }

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('detalle_tesoreria.fecha', [$fecha_inicio, $fecha_fin]);
        }

        return $query->orderBy('detalle_tesoreria.id', 'desc')->paginate($porPagina);
    }

    /**
     * Registra un nuevo movimiento en la tesorería y actualiza el saldo general.
     */
    public static function registrarMovimiento($concepto, $tipo, $monto, $fecha = null, $facturaId = null, $metodoPago = 'efectivo', $descripcion = null, $banco = null)
    {
        try {
            DB::beginTransaction();

            $saldoAnterior = self::obtenerBalance();
            $montoMovimiento = (float) $monto;

            if ($tipo === 'ingreso') {
                $saldoFinal = $saldoAnterior + $montoMovimiento;
            } elseif ($tipo === 'egreso') {
                $saldoFinal = $saldoAnterior - $montoMovimiento;
            } else {
                throw new \Exception("Tipo de movimiento financiero inválido: {$tipo}");
            }

            $fechaMovimiento = $fecha ?? Carbon::now()->toDateString();

            // Insertar en cabecera tesorería
            $tesoreriaId = DB::table('tesoreria')->insertGetId([
                'concepto' => $concepto,
                'tipo' => $tipo,
                'monto' => $montoMovimiento,
                'fecha' => $fechaMovimiento
            ]);

            // Insertar en detalle tesorería
            DB::table('detalle_tesoreria')->insert([
                'tesoreria_id' => $tesoreriaId,
                'factura_id' => $facturaId,
                'tipo_movimiento' => $tipo,
                'metodo_pago' => $metodoPago,
                'banco' => $banco,
                'descripcion' => $descripcion,
                'fecha' => $fechaMovimiento,
                'saldo_anterior' => $saldoAnterior,
                'movimiento' => $montoMovimiento,
                'saldo_final' => $saldoFinal
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene los datos para el reporte de tesorería (Query Builder).
     */
    public static function reporte($fecha_inicio = null, $fecha_fin = null)
    {
        $query = DB::table('detalle_tesoreria')
            ->join('tesoreria', 'detalle_tesoreria.tesoreria_id', '=', 'tesoreria.id')
            ->leftJoin('facturas', 'detalle_tesoreria.factura_id', '=', 'facturas.id')
            ->leftJoin('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'detalle_tesoreria.*',
                'tesoreria.concepto',
                'tesoreria.tipo as tesoreria_tipo',
                'facturas.numero_factura',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido'
            );

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('detalle_tesoreria.fecha', [$fecha_inicio, $fecha_fin]);
        }

        return $query->orderBy('detalle_tesoreria.id', 'desc')->get();
    }

    /**
     * Busca transacciones completas con datos de cliente, factura y productos.
     * Puede filtrar por cliente_id, búsqueda libre y rango de fechas.
     */
    public static function buscarTransacciones($buscar = null, $clienteId = null, $porPagina = 5, $fecha_inicio = null, $fecha_fin = null)
    {
        $query = DB::table('detalle_tesoreria')
            ->join('tesoreria', 'detalle_tesoreria.tesoreria_id', '=', 'tesoreria.id')
            ->leftJoin('facturas', 'detalle_tesoreria.factura_id', '=', 'facturas.id')
            ->leftJoin('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'detalle_tesoreria.*',
                'tesoreria.concepto',
                'tesoreria.tipo as tesoreria_tipo',
                'facturas.id as fac_id',
                'facturas.numero_factura',
                'facturas.tipo as factura_tipo',
                'facturas.fecha as factura_fecha',
                'facturas.subtotal as factura_subtotal',
                'facturas.impuesto as factura_impuesto',
                'facturas.descuento as factura_descuento',
                'facturas.total as factura_total',
                'facturas.estado as factura_estado',
                'clientes.id as cliente_id',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido',
                'clientes.cedula as cliente_cedula',
                'clientes.telefono as cliente_telefono',
                'clientes.email as cliente_email'
            );

        if ($clienteId) {
            $query->where('clientes.id', $clienteId);
        }

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('tesoreria.concepto', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.metodo_pago', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.descripcion', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.referencia_bancaria', 'like', "%{$buscar}%")
                  ->orWhere('facturas.numero_factura', 'like', "%{$buscar}%")
                  ->orWhere('clientes.nombre', 'like', "%{$buscar}%")
                  ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                  ->orWhere('clientes.cedula', 'like', "%{$buscar}%");
            });
        }

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('detalle_tesoreria.fecha', [$fecha_inicio, $fecha_fin]);
        }

        return $query->orderBy('detalle_tesoreria.id', 'desc')->paginate($porPagina);
    }

    /**
     * Obtiene todas las transacciones sin paginación para el reporte PDF.
     */
    public static function reporteTransacciones($buscar = null, $clienteId = null, $fecha_inicio = null, $fecha_fin = null)
    {
        $query = DB::table('detalle_tesoreria')
            ->join('tesoreria', 'detalle_tesoreria.tesoreria_id', '=', 'tesoreria.id')
            ->leftJoin('facturas', 'detalle_tesoreria.factura_id', '=', 'facturas.id')
            ->leftJoin('clientes', 'facturas.cliente_id', '=', 'clientes.id')
            ->select(
                'detalle_tesoreria.*',
                'tesoreria.concepto',
                'tesoreria.tipo as tesoreria_tipo',
                'facturas.id as fac_id',
                'facturas.numero_factura',
                'facturas.tipo as factura_tipo',
                'facturas.fecha as factura_fecha',
                'facturas.subtotal as factura_subtotal',
                'facturas.impuesto as factura_impuesto',
                'facturas.descuento as factura_descuento',
                'facturas.total as factura_total',
                'facturas.estado as factura_estado',
                'clientes.id as cliente_id',
                'clientes.nombre as cliente_nombre',
                'clientes.apellido as cliente_apellido',
                'clientes.cedula as cliente_cedula',
                'clientes.telefono as cliente_telefono',
                'clientes.email as cliente_email'
            );

        if ($clienteId) {
            $query->where('clientes.id', $clienteId);
        }

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('tesoreria.concepto', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.metodo_pago', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.descripcion', 'like', "%{$buscar}%")
                  ->orWhere('detalle_tesoreria.referencia_bancaria', 'like', "%{$buscar}%")
                  ->orWhere('facturas.numero_factura', 'like', "%{$buscar}%")
                  ->orWhere('clientes.nombre', 'like', "%{$buscar}%")
                  ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                  ->orWhere('clientes.cedula', 'like', "%{$buscar}%");
            });
        }

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('detalle_tesoreria.fecha', [$fecha_inicio, $fecha_fin]);
        }

        return $query->orderBy('detalle_tesoreria.id', 'desc')->get();
    }

    /**
     * Obtiene los detalles (productos) de una factura asociada a una transacción.
     */
    public static function obtenerProductosFactura($facturaId)
    {
        return DB::table('factura_detalles')
            ->join('productos', 'factura_detalles.producto_id', '=', 'productos.id_producto')
            ->select(
                'factura_detalles.*',
                'productos.nombre as producto_nombre',
                'productos.codigo_barra'
            )
            ->where('factura_detalles.factura_id', $facturaId)
            ->get();
    }

    /**
     * Obtiene todos los clientes que tienen transacciones registradas.
     */
    public static function obtenerClientesConTransacciones()
    {
        return DB::table('clientes')
            ->join('facturas', 'clientes.id', '=', 'facturas.cliente_id')
            ->join('detalle_tesoreria', 'facturas.id', '=', 'detalle_tesoreria.factura_id')
            ->select('clientes.id', 'clientes.nombre', 'clientes.apellido', 'clientes.cedula')
            ->distinct()
            ->orderBy('clientes.nombre')
            ->get();
    }
}
