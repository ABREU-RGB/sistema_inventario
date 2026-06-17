<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\vehiculos;

class VehiculoController extends Controller
{
    /**
     * Muestra la lista paginada de vehículos activos.
     */
    public function index(Request $request)
    {
        $buscar            = $request->input('buscar');
        $vehiculos         = vehiculos::listar($buscar);
        $marcas            = vehiculos::obtenerMarcas();
        $tipos_vehiculos   = vehiculos::obtenerTiposVehiculo();
        $conteoExistencias = vehiculos::conteoExistencias();

        if ($request->ajax()) {
            return view('vehiculos.components.index', compact('vehiculos', 'buscar', 'marcas', 'tipos_vehiculos', 'conteoExistencias'));
        }

        return view('vehiculos.index', compact('vehiculos', 'buscar', 'marcas', 'tipos_vehiculos', 'conteoExistencias'));
    }

    /**
     * Muestra el formulario para crear un nuevo vehículo.
     */
    public function create(Request $request)
    {
        $marcas          = vehiculos::obtenerMarcas();
        $tipos_vehiculos = vehiculos::obtenerTiposVehiculo();

        if ($request->ajax()) {
            return view('vehiculos.components.create', compact('marcas', 'tipos_vehiculos'));
        }

        return redirect()->route('vehiculos.index');
    }

    /**
     * Almacena un nuevo vehículo en la base de datos.
     */
    public function store(Request $request)
    {
        vehiculos::crear($request->only([
            'modelo', 'marca', 'placa', 'año', 'kilometraje',
            'color', 'tipo_combustible', 'tipo_motor',
            'tipo_transmision', 'serial', 'tipo_vehiculo', 'condicion',
        ]));

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Vehículo registrado correctamente.',
            ]);
        }

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo registrado correctamente.');
    }

    /**
     * Muestra el formulario de edición con los datos del vehículo.
     */
    public function edit(Request $request, $id)
    {
        $vehiculo        = vehiculos::buscarPorId($id);
        $marcas          = vehiculos::obtenerMarcas();
        $tipos_vehiculos = vehiculos::obtenerTiposVehiculo();

        if ($request->ajax()) {
            return view('vehiculos.components.edit', compact('vehiculo', 'id', 'marcas', 'tipos_vehiculos'));
        }

        return view('vehiculos.edit', compact('vehiculo', 'id', 'marcas', 'tipos_vehiculos'));
    }

    /**
     * Actualiza un vehículo existente.
     */
    public function update(Request $request, $id)
    {
        vehiculos::actualizar($id, $request->only([
            'modelo', 'marca', 'placa', 'año', 'kilometraje',
            'color', 'tipo_combustible', 'tipo_motor',
            'tipo_transmision', 'serial', 'tipo_vehiculo', 'condicion',
        ]));

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Vehículo actualizado correctamente.',
            ]);
        }

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo actualizado correctamente.');
    }

    /**
     * Eliminación lógica de un vehículo (status = 0).
     */
    public function destroy(Request $request, $id)
    {
        vehiculos::eliminar($id);

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Vehículo eliminado correctamente.',
            ]);
        }

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo eliminado correctamente.');
    }

    /**
     * Guarda una nueva marca.
     */
    public function storeMarca(Request $request)
    {
        vehiculos::crearMarca($request->input('marca'));

        return back()->with('success', 'Marca agregada correctamente.');
    }

    /**
     * Elimina físicamente una marca.
     */
    public function destroyMarca($id)
    {
        vehiculos::eliminarMarca($id);

        return back()->with('success', 'Marca eliminada correctamente.');
    }

    /**
     * Guarda un nuevo tipo de vehículo.
     */
    public function storeTipoVehiculo(Request $request)
    {
        vehiculos::crearTipoVehiculo($request->input('tipo_vehiculo'));

        return back()->with('success', 'Tipo de vehículo agregado correctamente.');
    }

    /**
     * Elimina físicamente un tipo de vehículo.
     */
    public function destroyTipoVehiculo($id)
    {
        vehiculos::eliminarTipoVehiculo($id);

        return back()->with('success', 'Tipo de vehículo eliminado correctamente.');
    }

    /**
     * Obtiene el historial de alquileres integrados de un vehículo y la lista de unidades disponibles.
     */
    public function alquileres($id)
    {
        $vehiculo = vehiculos::buscarPorId($id);
        $alquileres = vehiculos::obtenerAlquileresPorVehiculo($id);
        
        // Cargar únicamente vehículos disponibles del mismo modelo (filtrado independiente)
        $disponiblesRaw = vehiculos::obtenerDisponiblesPorModelo($vehiculo->modelo);
        
        // Asegurarse de incluir el vehículo actual para que pueda preseleccionarse aunque ya esté rentado
        $alreadyIn = false;
        foreach ($disponiblesRaw as $v) {
            if ($v->id_vehiculo == $id) {
                $alreadyIn = true;
                break;
            }
        }
        if (!$alreadyIn) {
            $currentRaw = vehiculos::buscarVehiculoParaSelect($id);
            if ($currentRaw) {
                $disponiblesRaw->push($currentRaw);
            }
        }

        // Agrupar por Marca y Modelo
        $disponibles = [];
        foreach ($disponiblesRaw as $v) {
            $key = $v->nombre_marca . ' ' . $v->modelo;
            $disponibles[$key][] = $v;
        }

        return view('vehiculos.components.alquileres_integrados', compact('vehiculo', 'alquileres', 'disponibles', 'id'));
    }

    /**
     * Registra un alquiler para un vehículo específico (con transacciones protegidas en el modelo).
     */
    public function registrarAlquiler(Request $request, $id)
    {
        $datos = $request->validate([
            'vehiculo_id'      => 'nullable|exists:vehiculos,id_vehiculo',
            'nombre_cliente'   => 'required|string|max:255',
            'apellido_cliente' => 'required|string|max:255',
            'cedula_cliente'   => 'required|string|max:255',
            'telefono_cliente' => 'required|string|max:255',
            'fecha_inicio'     => 'required|date|after_or_equal:today',
            'fecha_fin'        => 'required|date|after:fecha_inicio',
            'costo_alquiler'   => 'required|numeric|min:0',
            'descripcion'      => 'nullable|string|max:255',
        ], [
            'nombre_cliente.required'   => 'El nombre del cliente es obligatorio.',
            'apellido_cliente.required' => 'El apellido del cliente es obligatorio.',
            'cedula_cliente.required'   => 'La cédula del cliente es obligatoria.',
            'telefono_cliente.required' => 'El teléfono del cliente es obligatorio.',
            'fecha_inicio.required'     => 'La fecha de inicio es obligatoria.',
            'fecha_fin.required'        => 'La fecha de fin es obligatoria.',
            'fecha_fin.after'           => 'La fecha de fin debe ser posterior a la de inicio.',
            'costo_alquiler.required'   => 'El costo del alquiler es obligatorio.',
        ]);

        $datos['vehiculo_id'] = $datos['vehiculo_id'] ?? $id;

        [$isPass, $message] = vehiculos::registrarAlquiler($datos);

        return response()->json([
            'status'  => $isPass ? 'success' : 'error',
            'message' => $message,
        ], $isPass ? 200 : 400);
    }

    /**
     * Elimina lógicamente un alquiler (con transacciones protegidas en el modelo).
     */
    public function eliminarAlquiler($id)
    {
        [$isPass, $message] = vehiculos::eliminarAlquiler($id);

        return response()->json([
            'status'  => $isPass ? 'success' : 'error',
            'message' => $message,
        ], $isPass ? 200 : 400);
    }

    /**
     * Actualiza un alquiler para un vehículo específico (con transacciones protegidas en el modelo).
     */
    public function actualizarAlquiler(Request $request, $id)
    {
        $datos = $request->validate([
            'nombre_cliente'   => 'required|string|max:255',
            'apellido_cliente' => 'required|string|max:255',
            'cedula_cliente'   => 'required|string|max:255',
            'telefono_cliente' => 'required|string|max:255',
            'fecha_inicio'     => 'required|date',
            'fecha_fin'        => 'required|date|after:fecha_inicio',
            'costo_alquiler'   => 'required|numeric|min:0',
            'descripcion'      => 'nullable|string|max:255',
        ], [
            'nombre_cliente.required'   => 'El nombre del cliente es obligatorio.',
            'apellido_cliente.required' => 'El apellido del cliente es obligatorio.',
            'cedula_cliente.required'   => 'La cédula del cliente es obligatoria.',
            'telefono_cliente.required' => 'El teléfono del cliente es obligatorio.',
            'fecha_inicio.required'     => 'La fecha de inicio es obligatoria.',
            'fecha_fin.required'        => 'La fecha de fin es obligatoria.',
            'fecha_fin.after'           => 'La fecha de fin debe ser posterior a la de inicio.',
            'costo_alquiler.required'   => 'El costo del alquiler es obligatorio.',
        ]);

        [$isPass, $message] = vehiculos::actualizarAlquiler($id, $datos);

        return response()->json([
            'status'  => $isPass ? 'success' : 'error',
            'message' => $message,
        ], $isPass ? 200 : 400);
    }
}
