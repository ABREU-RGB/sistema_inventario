<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\FacturasExport;
use Maatwebsite\Excel\Facades\Excel;

class FacturaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        $facturas = Factura::buscarFacturas($buscar, 10, $fecha_inicio, $fecha_fin);

        if ($request->ajax()) {
            return view('facturas.components.indexContent', compact('facturas', 'buscar', 'fecha_inicio', 'fecha_fin'));
        }
        return view('facturas.index', compact('facturas', 'buscar', 'fecha_inicio', 'fecha_fin'));
    }

    public function create(Request $request)
    {
        $clientes = DB::table('clientes')->limit(5)->get();

        $productos = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select('productos.*', DB::raw('COALESCE(inventario.stock_actual, 0) as stock_actual'))
            ->where('productos.estatus', 1)
            ->get();

        if ($request->ajax()) {
            return view('facturas.components.createContent', compact('clientes', 'productos'));
        }

        return view('facturas.create', compact('clientes', 'productos'));
    }

    public function edit(Request $request, $id)
    {
        $factura = Factura::obtenerPorId($id);
        if (!$factura) {
            abort(404, 'Factura no encontrada');
        }

        $clientes = DB::table('clientes')->limit(5)->get();
        $clienteSeleccionado = DB::table('clientes')->where('id', $factura->cliente_id)->first();
        if ($clienteSeleccionado && !$clientes->contains('id', $clienteSeleccionado->id)) {
            $clientes->push($clienteSeleccionado);
        }

        $productos = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select('productos.*', DB::raw('COALESCE(inventario.stock_actual, 0) as stock_actual'))
            ->where('productos.estatus', 1)
            ->get();

        $detalles = Factura::obtenerDetalles($id);

        if ($request->ajax()) {
            return view('facturas.components.createContent', compact('clientes', 'productos', 'factura', 'detalles'));
        }

        return view('facturas.edit', compact('clientes', 'productos', 'factura', 'detalles'));
    }

    public function update(Request $request, $id)
    {
        // Cambia la validación y la lógica según tu implementación de edición de facturas
        $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
            'tipo' => 'required|string|in:contado,credito',
            'fecha' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'impuesto' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|string|in:pagada,pendiente,anulada',
            'metodo_pago' => 'nullable|string|max:100',
            'banco' => 'nullable|string|max:100',
            'detalles' => 'required|array|min:1',
            'detalles.*.producto_id' => 'required|integer|exists:productos,id_producto',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
            'detalles.*.descuento' => 'nullable|numeric|min:0',
        ]);

        $metodo = $request->input('metodo_pago');
        if (in_array($metodo, ['transferencia', 'pago_movil', 'tarjeta']) && !$request->input('banco')) {
            return back()->withErrors(['banco' => 'El campo Banco Asociado es obligatorio para el método de pago seleccionado.'])->withInput();
        }

        try {
            // Implementa aquí la actualización si necesitas editar facturas existentes
            return redirect()
                ->route('facturas.index')
                ->with('success', 'Factura actualizada correctamente.');
        } catch (Exception $e) {
            return back()
                ->withErrors(['general' => 'Error al actualizar la factura.'])
                ->withInput();
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
            'tipo' => 'required|string|in:contado,credito',
            'fecha' => 'required|date',
            'subtotal' => 'required|numeric|min:0',
            'impuesto' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'estado' => 'required|string|in:pagada,pendiente',
            'metodo_pago' => 'nullable|string|max:100',
            'banco' => 'nullable|string|max:100',
            'detalles' => 'required|array|min:1',
            'detalles.*.producto_id' => 'required|integer|exists:productos,id_producto',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
            'detalles.*.descuento' => 'nullable|numeric|min:0',
            'detalles.*.subtotal' => 'required|numeric|min:0'
        ]);

        $metodo = $request->input('metodo_pago');
        if (in_array($metodo, ['transferencia', 'pago_movil', 'tarjeta']) && !$request->input('banco')) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'El campo Banco Asociado es obligatorio para el método de pago seleccionado.'
                ], 422);
            }
            return back()->withErrors(['banco' => 'El campo Banco Asociado es obligatorio para el método de pago seleccionado.'])->withInput();
        }

        try {
            list($success, $message, $facturaId) = Factura::crearFacturaConDetalles($request->all());

            if ($success) {
                $pdfUrl = route('facturas.reporteFacturaPDF', ['id' => $facturaId]);

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => $message,
                        'factura_id' => $facturaId,
                        'pdf_url' => $pdfUrl
                    ], 200);
                }

                return redirect($pdfUrl);
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $message
                    ], 400);
                }

                return back()
                    ->withErrors(['general' => $message])
                    ->withInput();
            }
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error interno al registrar la factura: ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error interno al registrar la factura.'])
                ->withInput();
        }
    }

    public function buscarClientes(Request $request)
    {
        $term = $request->input('term');
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;

        $query = DB::table('clientes');

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                  ->orWhere('apellido', 'like', "%{$term}%")
                  ->orWhere('cedula', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $total = $query->count();
        $clientes = $query->orderBy('nombre')->offset(($page - 1) * $perPage)->limit($perPage)->get();

        $results = $clientes->map(function ($cli) {
            return [
                'id' => $cli->id,
                'text' => "{$cli->nombre} {$cli->apellido} (Céd: {$cli->cedula})"
            ];
        });

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => ($page * $perPage) < $total
            ]
        ]);
    }

    public function show(Request $request, $id)
    {
        try {
            $factura = Factura::obtenerPorId($id);
            if (!$factura) {
                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Factura no encontrada.'
                    ], 404);
                }

                abort(404, 'Factura no encontrada.');
            }

            $detalles = Factura::obtenerDetalles($id);

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'factura' => $factura,
                    'detalles' => $detalles
                ], 200);
            }

            return view('facturas.show', compact('factura', 'detalles'));
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al obtener los detalles de la factura: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['general' => 'Error al obtener los detalles de la factura.']);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            list($success, $message) = Factura::anularFactura($id);

            if ($success) {
                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => $message
                    ], 200);
                }

                return redirect()->route('facturas.index')->with('success', $message);
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $message
                    ], 400);
                }

                return redirect()->route('facturas.index')->with('error', $message);
            }
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al anular la factura: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('facturas.index')->with('error', 'Error al anular la factura: ' . $e->getMessage());
        }
    }

    public function reportePDF(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        $data = Factura::reporte($fecha_inicio, $fecha_fin);

        $pdf = PDF::loadView('facturas.reportePDF', compact('data', 'fecha_inicio', 'fecha_fin'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_facturas.pdf');
    }

    public function reporteFacturaPDF($id)
    {
        $factura = Factura::obtenerPorId($id);
        if (!$factura) {
            abort(404, 'Factura no encontrada.');
        }

        $detalles = Factura::obtenerDetalles($id);

        $pdf = PDF::loadView('facturas.facturaPDF', compact('factura', 'detalles'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("factura_{$factura->numero_factura}.pdf");
    }

    public function reporteExcel(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        return Excel::download(new FacturasExport($fecha_inicio, $fecha_fin), 'reporte_facturas.xlsx');
    }

    public function buscarProductos(Request $request)
    {
        $term = $request->input('term');
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 5;

        $query = DB::table('productos')
            ->leftJoin('inventario', 'productos.id_producto', '=', 'inventario.producto_id')
            ->select('productos.*', DB::raw('COALESCE(inventario.stock_actual, 0) as stock_actual'))
            ->where('productos.estatus', 1);

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('productos.nombre', 'like', "%{$term}%")
                  ->orWhere('productos.codigo_barra', 'like', "%{$term}%");
            });
        }

        $total = $query->count();
        $productos = $query->orderBy('productos.id_producto', 'desc')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get();

        $results = $productos->map(function ($p) {
            $stockLabel = ((int)$p->stock_actual <= 0) ? ' (Agotado)' : " (Stock: {$p->stock_actual})";
            return [
                'id' => $p->id_producto,
                'text' => "{$p->nombre} (Cód: {$p->codigo_barra}){$stockLabel}",
                'precio' => $p->precio,
                'descuento' => $p->descuento,
                'stock_actual' => $p->stock_actual
            ];
        });

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => ($page * $perPage) < $total
            ]
        ]);
    }
}
