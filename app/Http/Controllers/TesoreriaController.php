<?php

namespace App\Http\Controllers;

use App\Models\Tesoreria;
use Illuminate\Http\Request;
use Exception;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\TesoreriaExport;
use Maatwebsite\Excel\Facades\Excel;

class TesoreriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        $bancoSeleccionado = $request->input('banco'); // e.g. 'Banesco', 'Banco de Venezuela', or null/empty

        // Calculate balances dynamically
        $balanceGeneral = Tesoreria::obtenerBalance();
        
        $ingresosBanesco = \DB::table('detalle_tesoreria')->where('banco', 'Banesco')->where('tipo_movimiento', 'ingreso')->sum('movimiento');
        $egresosBanesco = \DB::table('detalle_tesoreria')->where('banco', 'Banesco')->where('tipo_movimiento', 'egreso')->sum('movimiento');
        $balanceBanesco = $ingresosBanesco - $egresosBanesco;

        $ingresosVenezuela = \DB::table('detalle_tesoreria')->where('banco', 'Banco de Venezuela')->where('tipo_movimiento', 'ingreso')->sum('movimiento');
        $egresosVenezuela = \DB::table('detalle_tesoreria')->where('banco', 'Banco de Venezuela')->where('tipo_movimiento', 'egreso')->sum('movimiento');
        $balanceVenezuela = $ingresosVenezuela - $egresosVenezuela;

        $balanceCaja = $balanceGeneral - $balanceBanesco - $balanceVenezuela;

        // Fetch movements only if a bank/account is selected to keep the listing organized
        $movimientos = null;
        if ($bancoSeleccionado) {
            $movimientos = Tesoreria::buscarMovimientos($buscar, 5, $fecha_inicio, $fecha_fin, $bancoSeleccionado);
        }

        if ($request->ajax()) {
            return view('tesoreria.components.indexContent', compact(
                'movimientos', 'buscar', 'bancoSeleccionado',
                'balanceGeneral', 'balanceBanesco', 'balanceVenezuela', 'balanceCaja',
                'fecha_inicio', 'fecha_fin'
            ));
        }
        return view('tesoreria.index', compact(
            'movimientos', 'buscar', 'bancoSeleccionado',
            'balanceGeneral', 'balanceBanesco', 'balanceVenezuela', 'balanceCaja',
            'fecha_inicio', 'fecha_fin'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'concepto' => 'required|string|max:255',
            'tipo' => 'required|string|in:ingreso,egreso',
            'monto' => 'required|numeric|min:0.01',
            'fecha' => 'required|date',
            'metodo_pago' => 'required|string|max:100',
            'banco' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string'
        ]);

        try {
            Tesoreria::registrarMovimiento(
                $request->concepto,
                $request->tipo,
                $request->monto,
                $request->fecha,
                null, // No invoice for manual entries
                $request->metodo_pago,
                $request->descripcion,
                $request->banco
            );

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Movimiento registrado correctamente.'
                ], 200);
            }

            return redirect()
                ->route('tesoreria.index')
                ->with('success', 'Movimiento registrado correctamente.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al registrar el movimiento. ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error al registrar el movimiento.'])
                ->withInput();
        }
    }

    public function reportePDF(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        $data = Tesoreria::reporte($fecha_inicio, $fecha_fin);

        $pdf = PDF::loadView('tesoreria.reportePDF', compact('data', 'fecha_inicio', 'fecha_fin'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_tesoreria.pdf');
    }

    public function reporteExcel(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        return Excel::download(new TesoreriaExport($fecha_inicio, $fecha_fin), 'reporte_tesoreria.xlsx');
    }

    /**
     * Vista de historial completo de transacciones con detalles de cliente y productos.
     */
    public function historialTransacciones(Request $request)
    {
        $buscar = $request->input('buscar');
        $clienteId = $request->input('cliente_id');
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');

        $transacciones = Tesoreria::buscarTransacciones($buscar, $clienteId, 5, $fecha_inicio, $fecha_fin);
        $clientes = Tesoreria::obtenerClientesConTransacciones();

        // Obtener info del cliente seleccionado si hay filtro
        $clienteSeleccionado = null;
        if ($clienteId) {
            $clienteSeleccionado = $clientes->firstWhere('id', (int) $clienteId);
        }

        if ($request->ajax()) {
            return view('tesoreria.components.historialContent', compact(
                'transacciones', 'clientes', 'buscar', 'clienteId', 'clienteSeleccionado',
                'fecha_inicio', 'fecha_fin'
            ));
        }

        return view('tesoreria.historial', compact(
            'transacciones', 'clientes', 'buscar', 'clienteId', 'clienteSeleccionado',
            'fecha_inicio', 'fecha_fin'
        ));
    }

    /**
     * Devuelve los detalles de productos de una transacción (via AJAX).
     */
    public function detalleTransaccion($id)
    {
        try {
            $detalle = \DB::table('detalle_tesoreria')
                ->join('tesoreria', 'detalle_tesoreria.tesoreria_id', '=', 'tesoreria.id')
                ->leftJoin('facturas', 'detalle_tesoreria.factura_id', '=', 'facturas.id')
                ->leftJoin('users', 'facturas.cliente_id', '=', 'users.id')
                ->select(
                    'detalle_tesoreria.*',
                    'tesoreria.concepto',
                    'facturas.id as fac_id',
                    'facturas.numero_factura',
                    'facturas.tipo as factura_tipo',
                    'facturas.subtotal as factura_subtotal',
                    'facturas.impuesto as factura_impuesto',
                    'facturas.descuento as factura_descuento',
                    'facturas.total as factura_total',
                    'facturas.estado as factura_estado',
                    'users.name as cliente_nombre',
                    'users.apellido as cliente_apellido',
                    'users.cedula as cliente_cedula',
                    'users.telefono as cliente_telefono',
                    'users.email as cliente_email',
                    'users.direccion as cliente_direccion'
                )
                ->where('detalle_tesoreria.id', $id)
                ->first();

            if (!$detalle) {
                return response()->json(['status' => 'error', 'message' => 'Transacción no encontrada.'], 404);
            }

            $productos = [];
            if ($detalle->fac_id) {
                $productos = Tesoreria::obtenerProductosFactura($detalle->fac_id);
            }

            return response()->json([
                'status' => 'success',
                'detalle' => $detalle,
                'productos' => $productos
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener los detalles: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Genera el reporte PDF del historial de transacciones, filtrado por cliente, búsqueda y rango de fechas.
     */
    public function reporteHistorialPDF(Request $request)
    {
        $buscar = $request->input('buscar');
        $clienteId = $request->input('cliente_id');
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');

        $data = Tesoreria::reporteTransacciones($buscar, $clienteId, $fecha_inicio, $fecha_fin);

        $cliente = null;
        if ($clienteId) {
            $cliente = \DB::table('users')->where('id', $clienteId)->first();
        }

        $pdf = PDF::loadView('tesoreria.reporteHistorialPDF', compact('data', 'cliente', 'buscar', 'fecha_inicio', 'fecha_fin'))
            ->setPaper('a4', 'landscape'); // landscape gives more room for tables with many columns!

        return $pdf->stream('reporte_historial_transacciones.pdf');
    }
}
