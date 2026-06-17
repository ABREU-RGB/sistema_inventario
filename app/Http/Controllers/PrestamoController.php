<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\PrestamosExport;
use Maatwebsite\Excel\Facades\Excel;

class PrestamoController extends Controller
{
    /**
     * Muestra la vista principal (La tabla de préstamos).
     * Nota para la clase: Si la petición viene por AJAX (motor SPA), solo devolvemos
     * el pedazo de HTML de la tabla. Si no, devolvemos la vista completa.
     */
    public function index(Request $request)
    {
        // 1. Capturamos lo que el usuario quiere filtrar
        $buscar = $request->input('buscar');
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');

        // 2. Llamamos a nuestra función optimizada en el Modelo
        [$data, $libros] = Prestamo::mostrarDatos($buscar, $fecha_inicio, $fecha_fin);
        
        // 3. Devolvemos la respuesta según cómo la pidió el navegador
        if ($request->ajax()) {
            return view('prestamo.table', compact('data', 'libros'));
        }

        return view('prestamo.index', compact('data', 'libros'));
    }

    /**
     * Devuelve el formulario HTML vacío para crear un nuevo préstamo.
     */
    public function create(Request $request)
    {
        // Traemos las listas para los campos select (aunque usemos buscador dinámico, sirve de respaldo)
        [$estudiantes, $libros] = Prestamo::obtenerTodos();

        if ($request->ajax()) {
            return view('prestamo.create', compact('estudiantes', 'libros'));
        }

        return redirect()->route('prestamo.index');
    }

    /**
     * Recibe los datos del formulario de Creación y los manda al modelo.
     */
    public function guardar(Request $request)
    {
        // 1. Validación de seguridad para que no nos envíen basura
        $validate = $request->validate([
            'estudiante_id' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'descripcion' => 'nullable|string|max:100',
            'libros' => 'required|array|min:1',
            'libros.*.libro_id' => 'required|exists:libros,id',
            'libros.*.cantidad' => 'required|integer|min:1',
        ]);
        
        // 2. Intentamos crear el registro. El modelo nos avisa si hubo éxito y nos da un mensaje (Ej: el error exacto de stock)
        [$isPass, $message] = Prestamo::crear($validate);

        // 3. Respondemos con un JSON (JavaScript lo leerá para mostrar el SweetAlert)
        return response()->json([
            'status' => $isPass ? 'success' : 'error',
            'message' => $message
        ]);
    }

    /**
     * Busca los datos de un préstamo en específico para meterlos en el formulario de "Editar".
     */
    public function edit(int $id)
    {
        [$estudiantes, $libros] = Prestamo::obtenerTodos();

        try {
            // Llamamos a la función traducida en el modelo
            [$data, $detalleLibros] = Prestamo::obtenerDatosEdicion($id);
        } catch (\Exception $e) {
            // Si el ID no existe o lo manipularon en la URL
            if (request()->ajax()) {
                return response()->json(['error' => 'El préstamo solicitado no existe.'], 404);
            }
            return redirect()->route('prestamo.index')->with('error', 'El préstamo solicitado no existe.');
        }

        if (request()->ajax()) {
            return view('prestamo.edit', compact('estudiantes', 'libros', 'data', 'detalleLibros'));
        }

        return redirect()->route('prestamo.index');
    }

    /**
     * Procesa los datos que vienen del formulario de "Editar" y actualiza la Base de Datos.
     */
    public function update(Request $request, int $id)
    {
        $validate = $request->validate([
            'estudiante_id' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'descripcion' => 'nullable|string|max:100',
            'libros' => 'required|array|min:1',
            'libros.*.libro_id' => 'required|exists:libros,id',
            'libros.*.cantidad' => 'required|integer|min:1',
        ]);

        [$isPass, $message] = Prestamo::actualizar($validate, $id);

        return response()->json([
            'status' => $isPass ? 'success' : 'error',
            'message' => $message
        ]);
    }

    /**
     * Anula un préstamo. Funciona como un borrado lógico y regresa el inventario.
     */
    public function destroy(Request $request, int $id)
    {
        [$isPass, $message] = Prestamo::eliminar($id);

        if ($request->ajax()) {
            return response()->json([
                'status' => $isPass ? 'success' : 'error',
                'message' => $message
            ]);
        }

        return redirect()->route('prestamo.index')->with($isPass ? 'success' : 'error', $message);
    }

    /**
     * Marca un préstamo como devuelto/entregado.
     */
    public function entregar(Request $request, int $id)
    {
        [$isPass, $message] = Prestamo::entregarPrestamo($id);
        
        if ($request->ajax()) {
            return response()->json([
                'status' => $isPass ? 'success' : 'error',
                'message' => $message
            ]);
        }
        
        return redirect()->route('prestamo.index')->with($isPass ? 'success' : 'error', $message);
    }

    /**
     * Para el Modal (Ojo): Trae la lista de libros específica al darle click al botón "ver detalles".
     */
    public function details(Request $request)
    {
        $id = $request->input('id');
        // Llamamos a la función optimizada
        $data = Prestamo::obtenerDetalles($id);

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Reportes PDF
     */
    public function reporte(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');

        $data = Prestamo::reporte($fecha_inicio, $fecha_fin);

        $pdf = PDF::loadView('prestamo.reportePDF', compact('data', 'fecha_inicio', 'fecha_fin'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_prestamos.pdf');
    }

    /**
     * Reportes Excel
     */
    public function reporteExcel(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');

        return Excel::download(new PrestamosExport($fecha_inicio, $fecha_fin), 'reporte_prestamos.xlsx');
    }

    /**
     * [NUEVA LÓGICA] Buscador de Estudiantes para el formulario.
     * Muestra los últimos 5 si está vacío.
     */
    public function buscarEstudiantes(Request $request)
    {
        $term = $request->input('q');
        
        $query = DB::table('users')->select('id', 'name as text');

        if ($term) {
            // Si escribió algo, busca coincidencias
            $query->where('name', 'LIKE', "%{$term}%")->limit(15);
        } else {
            // Si hizo clic sin escribir, le mostramos los últimos 5 estudiantes registrados
            $query->orderBy('id', 'desc')->limit(5);
        }

        return response()->json($query->get());
    }

     /**
     * [NUEVA LÓGICA ESTRICTA DE STOCK] Buscador de Libros.
     * Muestra los últimos 5 libros disponibles si está vacío.
     * Jamás muestra libros sin stock.
     */
    public function buscarLibros(Request $request)
    {
        $term = $request->input('q');

        // Condición Base: El libro TIENE que estar activo y TENER stock
        $query = DB::table('libros')
            ->select('id', DB::raw("CONCAT(titulo, ' - ', autor) as text"))
            ->where('cantidad_stock', '>', 0)
            ->where('estatus', 1);

        if ($term) {
            // Filtro por lo que escribió el usuario (agrupado en un sub-where)
            $query->where(function($q) use ($term) {
                $q->where('titulo', 'LIKE', "%{$term}%")
                  ->orWhere('autor', 'LIKE', "%{$term}%");
            })->limit(15);
        } else {
            // Si el input está vacío, muestra los últimos 5 libros agregados al inventario que tienen disponibilidad
            $query->orderBy('id', 'desc')->limit(5);
        }
        
        return response()->json($query->get());
    }
}