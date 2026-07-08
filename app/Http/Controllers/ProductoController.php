<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Exception;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\ProductosExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $productos = Producto::buscarProductos($buscar, 10);

        if ($request->ajax()) {
            return view('productos.components.indexContent', compact('productos', 'buscar'));
        }
        return view('productos.index', compact('productos', 'buscar'));
    }

    public function create(Request $request)
    {
        if ($request->ajax()) {
            return view('productos.components.createContent');
        }
        return redirect()->route('productos.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo_barra' => 'nullable|string|max:255|unique:productos,codigo_barra',
            'nombre' => 'required|string|max:50',
            'marca' => 'required|string|max:50',
            'categoria' => 'required|string|max:100',
            'tiene_medidas' => 'nullable|in:1',
            'tiene_talla' => 'nullable|in:1',
            'talla' => 'nullable|string|max:10',
            'peso' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:50',
            'alto' => 'nullable|numeric|min:0',
            'ancho' => 'nullable|numeric|min:0',
            'precio' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'estatus' => 'required|integer',
            'stock_inicial' => 'nullable|integer|min:0',
        ]);

        try {
            Producto::crear($request->all());

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Producto creado correctamente.'
                ], 200);
            }

            return redirect()
                ->route('productos.index')
                ->with('success', 'Producto creado correctamente.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al crear el producto. ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error al crear el producto.'])
                ->withInput();
        }
    }

    public function edit($id)
    {
        $producto = Producto::obtenerPorId($id);
        if (!$producto) {
            abort(404, 'Producto no encontrado');
        }

        if (request()->ajax()) {
            return view('productos.components.editContent', compact('producto', 'id'));
        }
        return view('productos.edit', compact('producto', 'id'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'codigo_barra' => 'nullable|string|max:255|unique:productos,codigo_barra,' . $id . ',id_producto',
            'nombre' => 'required|string|max:50',
            'marca' => 'required|string|max:50',
            'categoria' => 'required|string|max:100',
            'tiene_medidas' => 'nullable|in:1',
            'tiene_talla' => 'nullable|in:1',
            'talla' => 'nullable|string|max:10',
            'peso' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:50',
            'alto' => 'nullable|numeric|min:0',
            'ancho' => 'nullable|numeric|min:0',
            'precio' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'estatus' => 'required|integer',
            'stock_actual' => 'nullable|integer|min:0',
        ]);

        try {
            Producto::actualizar($id, $request->all());

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Producto actualizado correctamente.'
                ], 200);
            }

            return redirect()
                ->route('productos.index')
                ->with('success', 'Producto actualizado correctamente.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al actualizar el producto. ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error al actualizar el producto.'])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            Producto::eliminar($id);
            return redirect()
                ->route('productos.index')
                ->with('success', 'Producto eliminado correctamente.');
        } catch (Exception $e) {
            return redirect()
                ->route('productos.index')
                ->with('error', 'Error al eliminar el producto: ' . $e->getMessage());
        }
    }

    public function reportePDF(Request $request)
    {
        $buscar = $request->input('buscar');
        $data = Producto::reporte($buscar);

        $pdf = PDF::loadView('productos.reportePDF', compact('data', 'buscar'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_productos.pdf');
    }

    public function reporteIndividualPDF($id)
    {
        $producto = Producto::obtenerPorId($id);
        if (!$producto) {
            abort(404, 'Producto no encontrado');
        }

        $pdf = PDF::loadView('productos.reporteProductoPDF', compact('producto'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_producto_' . $producto->id_producto . '.pdf');
    }

    public function reporteExcel(Request $request)
    {
        $buscar = $request->input('buscar');
        return Excel::download(new ProductosExport($buscar), 'reporte_productos.xlsx');
    }
}
