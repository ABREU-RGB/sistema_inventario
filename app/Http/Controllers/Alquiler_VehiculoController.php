<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alquiler_Vehiculo;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\PrestamosExport;
use Maatwebsite\Excel\Facades\Excel;

class Alquiler_VehiculoController extends Controller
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
        [$data, $vehiculos] = Alquiler_Vehiculo::mostrarDatos($buscar, $fecha_inicio, $fecha_fin);

        // 3. Devolvemos la respuesta según cómo la pidió el navegador
        if ($request->ajax()) {
            return view('alquiler_vehiculo.table', compact('data', 'vehiculos'));
        }

        return view('alquiler_vehiculo.index', compact('data', 'vehiculos'));
    }

    /**
     * Devuelve el formulario HTML vacío para crear un nuevo préstamo.
     */
    public function create(Request $request)
    {
        // Traemos las listas para los campos select (aunque usemos buscador dinámico, sirve de respaldo)
        [$clientes, $vehiculos] = Alquiler_Vehiculo::obtenerTodos();

        if ($request->ajax()) {
            return view('alquiler_vehiculo.create', compact('clientes', 'vehiculos'));
        }

        return redirect()->route('alquiler_vehiculo.index');
    }

    /**
     * Recibe los datos del formulario de Creación y los manda al modelo.
     */
    public function guardar(Request $request)
    {
        // 1. Validación de seguridad para que no nos envíen basura
        $validate = $request->validate([
            'id_cliente' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'descripcion' => 'nullable|string|max:100',
            'subtotal' => 'required|numeric|min:0',
            'iva' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'vehiculos' => 'required|array|min:1',
            'vehiculos.*.id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'vehiculos.*.precio_por_hora' => 'required|numeric|min:0',
            'vehiculos.*.horas' => 'required|integer|min:1',
            'vehiculos.*.subtotal_vehiculo' => 'required|numeric|min:0',
            'vehiculos.*.iva_vehiculo' => 'required|numeric|min:0',
            'vehiculos.*.total_vehiculo' => 'required|numeric|min:0',
        ]);

        // 2. Intentamos crear el registro. El modelo nos avisa si hubo éxito y nos da un mensaje (Ej: el error exacto de stock)
        [$isPass, $message] = Alquiler_Vehiculo::crear($validate);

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
        [$clientes, $vehiculos] = Alquiler_Vehiculo::obtenerTodos();

        try {
            // Llamamos a la función traducida en el modelo
            [$data, $detalleAlquiler] = Alquiler_Vehiculo::obtenerDatosEdicion($id);
        } catch (\Exception $e) {
            // Si el ID no existe o lo manipularon en la URL
            if (request()->ajax()) {
                return response()->json(['error' => 'El préstamo solicitado no existe.'], 404);
            }
            return redirect()->route('alquiler_vehiculo.index')->with('error', 'El Alquiler solicitado no existe.');
        }

        if (request()->ajax()) {
            return view('alquiler_vehiculo.edit', compact('clientes', 'vehiculos', 'data', 'detalleAlquiler'));
        }

        return redirect()->route('alquiler_vehiculo.index');
    }

    /**
     * Procesa los datos que vienen del formulario de "Editar" y actualiza la Base de Datos.
     */
    public function update(Request $request, int $id)
    {
        $validate = $request->validate([
            'id_cliente' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'descripcion' => 'nullable|string|max:100',
            'subtotal' => 'required|numeric|min:0',
            'iva' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'vehiculos' => 'required|array|min:1',
            'vehiculos.*.id_vehiculo' => 'required|exists:vehiculos,id_vehiculo',
            'vehiculos.*.precio_por_hora' => 'required|numeric|min:0',
            'vehiculos.*.horas' => 'required|integer|min:1',
            'vehiculos.*.subtotal_vehiculo' => 'required|numeric|min:0',
            'vehiculos.*.iva_vehiculo' => 'required|numeric|min:0',
            'vehiculos.*.total_vehiculo' => 'required|numeric|min:0',
        ]);

        [$isPass, $message] = Alquiler_Vehiculo::actualizar($validate, $id);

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
        [$isPass, $message] = Alquiler_Vehiculo::eliminar($id);

        if ($request->ajax()) {
            return response()->json([
                'status' => $isPass ? 'success' : 'error',
                'message' => $message
            ]);
        }

        return redirect()->route('alquiler_vehiculo.index')->with($isPass ? 'success' : 'error', $message);
    }

    /**
     * Marca un préstamo como devuelto/entregado.
     */
    public function entregar(Request $request, int $id)
    {
        [$isPass, $message] = Alquiler_Vehiculo::entregarPrestamo($id);

        if ($request->ajax()) {
            return response()->json([
                'status' => $isPass ? 'success' : 'error',
                'message' => $message
            ]);
        }

        return redirect()->route('alquiler_vehiculo.index')->with($isPass ? 'success' : 'error', $message);
    }

    /**
     * Para el Modal (Ojo): Trae la lista de vehículos específica al darle click al botón "ver detalles".
     */
    public function details(Request $request)
    {
        $id = $request->input('id');
        // Llamamos a la función optimizada
        $data = Alquiler_Vehiculo::obtenerDetalles($id);

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * [NUEVA LÓGICA] Buscador de Estudiantes para el formulario.
     * Muestra los últimos 5 si está vacío.
     */
    public function buscarClientes(Request $request)
    {
        $term = $request->input('q');
        $data = Alquiler_Vehiculo::buscarClientes($term);

        return response()->json($data);
    }

    /**
     * [NUEVA LÓGICA ESTRICTA DE STOCK] Buscador de vehículos.
     * Muestra los últimos 5 vehículos disponibles si está vacío.
     * Jamás muestra vehículos no activos.
     */
    public function buscarVehiculos(Request $request)
    {
        $term = $request->input('q');
        $data = Alquiler_Vehiculo::buscarVehiculos($term);

        return response()->json($data);
    }
}
