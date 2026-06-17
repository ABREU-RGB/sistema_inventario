<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\InventarioExport;
use Maatwebsite\Excel\Facades\Excel;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $inventarios = Inventario::buscarInventarios($buscar, 10);
        $productos = DB::table('productos')->where('estatus', 1)->get(); // Para el selector de ajuste

        if ($request->ajax()) {
            return view('inventario.components.indexContent', compact('inventarios', 'buscar', 'productos'));
        }
        return view('inventario.index', compact('inventarios', 'buscar', 'productos'));
    }

    public function ajustar(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|integer|exists:productos,id_producto',
            'cantidad' => 'required|integer|min:1',
            'tipo_movimiento' => 'required|string|in:entrada,salida',
            'referencia' => 'nullable|string|max:255',
            'observacion' => 'nullable|string',
            'fecha' => 'required|date'
        ]);

        try {
            Inventario::registrarMovimiento(
                $request->producto_id,
                $request->cantidad,
                $request->tipo_movimiento,
                $request->referencia ?? 'Ajuste Manual',
                $request->observacion ?? 'Ajuste manual de inventario',
                $request->fecha
            );

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Inventario ajustado correctamente.'
                ], 200);
            }

            return redirect()
                ->route('inventario.index')
                ->with('success', 'Inventario ajustado correctamente.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al ajustar el inventario. ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error al ajustar el inventario.'])
                ->withInput();
        }
    }

    public function historial($id)
    {
        try {
            $historial = Inventario::obtenerHistorial($id);
            $inventario = DB::table('inventario')
                ->join('productos', 'inventario.producto_id', '=', 'productos.id_producto')
                ->select('inventario.*', 'productos.nombre as producto_nombre', 'productos.codigo_barra')
                ->where('inventario.id', $id)
                ->first();

            return response()->json([
                'status' => 'success',
                'inventario' => $inventario,
                'historial' => $historial
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al cargar el historial: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reportePDF(Request $request)
    {
        $buscar = $request->input('buscar');
        $data = Inventario::reporte($buscar);

        $pdf = PDF::loadView('inventario.reportePDF', compact('data', 'buscar'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_inventario.pdf');
    }

    public function reporteExcel(Request $request)
    {
        $buscar = $request->input('buscar');
        return Excel::download(new InventarioExport($buscar), 'reporte_inventario.xlsx');
    }
}
