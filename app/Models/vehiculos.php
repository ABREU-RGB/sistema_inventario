<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Console\Migrations\StatusCommand;

class vehiculos
{
    protected static $table = 'vehiculos';

    /**
     * Obtiene la lista paginada de vehículos activos con sus relaciones (marca, tipo).
     * Además realiza un leftJoinSub con la cantidad de existencias de ese modelo/marca en tiempo real.
     */
    public static function listar($buscar = null, $porPagina = 5)
    {
        // Subconsulta para contar por modelo y marca (agrupamiento e inventario dinámico)
        $subQuery = DB::table('vehiculos')
            ->select('marca as sub_marca', 'modelo as sub_modelo', DB::raw('count(*) as total_existencias'))
            ->where('status', '>', 0)
            ->groupBy('marca', 'modelo');

        $query = DB::table('vehiculos')
            ->leftJoin('marca', 'vehiculos.marca', '=', 'marca.id_marca')
            ->leftJoin('tipo_vehiculo', 'vehiculos.tipo_vehiculo', '=', 'tipo_vehiculo.id_tipo_vehiculo')
            ->leftJoinSub($subQuery, 'existencias', function ($join) {
                $join->on('vehiculos.marca', '=', 'existencias.sub_marca')
                    ->on('vehiculos.modelo', '=', 'existencias.sub_modelo');
            })
            ->select(
                'vehiculos.*',
                'marca.marca as nombre_marca',
                'tipo_vehiculo.tipo_vehiculo as nombre_tipo_vehiculo',
                'existencias.total_existencias'
            )
            ->where('vehiculos.status', '>', 0);

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('vehiculos.modelo', 'like', "%{$buscar}%")
                    ->orWhere('marca.marca', 'like', "%{$buscar}%")
                    ->orWhere('vehiculos.placa', 'like', "%{$buscar}%")
                    ->orWhere('vehiculos.serial', 'like', "%{$buscar}%");
            });
        }

        return $query->paginate($porPagina);
    }

    /**
     * Obtiene la lista completa de todos los vehículos activos (para dropdowns de asignación/renta).
     */
    public static function listarTodos()
    {
        return DB::table('vehiculos')
            ->leftJoin('marca', 'vehiculos.marca', '=', 'marca.id_marca')
            ->select('vehiculos.id_vehiculo', 'vehiculos.modelo', 'vehiculos.placa', 'marca.marca as nombre_marca')
            ->where('vehiculos.status', '>', 0)
            ->get();
    }

    /**
     * Determina la cantidad de unidades existentes por marca y modelo utilizando groupBy y count.
     * (LOGICA DE CONTEO Y CANTIDAD DISPONIBLE)
     */
    public static function conteoExistencias()
    {
        return DB::table('vehiculos')
            ->leftJoin('marca', 'vehiculos.marca', '=', 'marca.id_marca')
            ->select('marca.marca as nombre_marca', 'vehiculos.modelo', DB::raw('count(*) as cantidad'))
            ->where('vehiculos.status', 1)
            ->groupBy('marca.marca', 'vehiculos.modelo')
            ->get();
    }

    /**
     * Busca un vehículo por su ID.
     */
    public static function buscarPorId($id)
    {
        return DB::table('vehiculos')->where('id_vehiculo', $id)->first();
    }

    /**
     * Inserta un nuevo vehículo en la base de datos.
     */
    public static function crear(array $datos)
    {
        return DB::table('vehiculos')->insert([
            'modelo'            => $datos['modelo'],
            'marca'             => $datos['marca'],
            'placa'             => $datos['placa'],
            'año'               => $datos['año'],
            'kilometraje'       => $datos['kilometraje'],
            'color'             => $datos['color'],
            'tipo_combustible'  => $datos['tipo_combustible'],
            'tipo_motor'        => $datos['tipo_motor'],
            'tipo_transmision'  => $datos['tipo_transmision'],
            'serial'            => $datos['serial'],
            'tipo_vehiculo'     => $datos['tipo_vehiculo'],
            'condicion'         => $datos['condicion'],
            'status'            => 1,
            'created_at'        => Carbon::now(),
        ]);
    }

    /**
     * Actualiza un vehículo existente por su ID.
     */
    public static function actualizar($id, array $datos)
    {
        return DB::table('vehiculos')->where('id_vehiculo', $id)->update([
            'modelo'            => $datos['modelo'],
            'marca'             => $datos['marca'],
            'placa'             => $datos['placa'],
            'año'               => $datos['año'],
            'kilometraje'       => $datos['kilometraje'],
            'color'             => $datos['color'],
            'tipo_combustible'  => $datos['tipo_combustible'],
            'tipo_motor'        => $datos['tipo_motor'],
            'tipo_transmision'  => $datos['tipo_transmision'],
            'serial'            => $datos['serial'],
            'tipo_vehiculo'     => $datos['tipo_vehiculo'],
            'condicion'         => $datos['condicion'],
            'updated_at'        => Carbon::now(),
        ]);
    }

    /**
     * Eliminación lógica: cambia el status a 0.
     */
    public static function eliminar($id)
    {
        return DB::table('vehiculos')->where('id_vehiculo', $id)->update([
            'status'     => 0,
            'updated_at' => Carbon::now(),
        ]);
    }

    // ─── Marcas ───────────────────────────────────────────────

    /**
     * Obtiene todas las marcas.
     */
    public static function obtenerMarcas()
    {
        return DB::table('marca')->where('status', 1)->get();
    }

    /**
     * Inserta una nueva marca.
     */
    public static function crearMarca($nombre)
    {
        return DB::table('marca')->insert(['marca' => $nombre, 'created_at' => Carbon::now()]);
    }

    /**
     * Elimina físicamente una marca por su ID.
     */
    public static function eliminarMarca($id)
    {
        return DB::table('marca')->where('id_marca', $id)->update(['status' => 0, 'updated_at' => Carbon::now()]);
    }

    // ─── Tipos de Vehículo ───────────────────────────────────

    /**
     * Obtiene todos los tipos de vehículo.
     */
    public static function obtenerTiposVehiculo()
    {
        return DB::table('tipo_vehiculo')->where('status', 1)->get();
    }

    /**
     * Inserta un nuevo tipo de vehículo.
     */
    public static function crearTipoVehiculo($nombre)
    {
        return DB::table('tipo_vehiculo')->insert(['tipo_vehiculo' => $nombre, 'created_at' => Carbon::now()]);
    }

    /**
     * Elimina físicamente un tipo de vehículo por su ID.
     */
    public static function eliminarTipoVehiculo($id)
    {
        return DB::table('tipo_vehiculo')->where('id_tipo_vehiculo', $id)->update(['status' => 0, 'updated_at' => Carbon::now()]);
    }

    // ─── LÓGICA DE ALQUILERES INTEGRADA ──────────────────────

    /**
     * Obtiene el historial de alquileres activos filtrado por el ID del vehículo.
     * Realiza un constructor de consultas puro (DB::table)
     */
    public static function obtenerAlquileresPorVehiculo($vehiculoId)
    {
        return DB::table('alquiler_vehiculo')
            ->select('alquiler_vehiculo.*')
            ->join('detalle_alquiler_vehiculo', 'detalle_alquiler_vehiculo.id_alquiler_vehiculo', '=', 'alquiler_vehiculo.id_alquiler_vehiculo')
            ->where('detalle_alquiler_vehiculo.id_vehiculo', $vehiculoId)
            ->where('alquiler_vehiculo.estatus', '>', 0)
            ->where('detalle_alquiler_vehiculo.estatus', '>', 0)
            ->orderBy('alquiler_vehiculo.fecha_inicio', 'desc')
            ->distinct()
            ->get();
    }

    /**
     * Obtiene todos los vehículos disponibles para alquiler.
     */
    public static function obtenerDisponiblesParaAlquiler()
    {
        return DB::table('vehiculos')
            ->leftJoin('marca', 'vehiculos.marca', '=', 'marca.id_marca')
            ->select('vehiculos.id_vehiculo', 'vehiculos.modelo', 'vehiculos.placa', 'marca.marca as nombre_marca')
            ->where('vehiculos.status', 1)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('alquiler_vehiculo')
                    ->whereColumn('alquiler_vehiculo.vehiculo_id', 'vehiculos.id_vehiculo')
                    ->where('alquiler_vehiculo.estatus', '>', 0)
                    ->where('alquiler_vehiculo.fecha_inicio', '<=', \Carbon\Carbon::now()->toDateString())
                    ->where('alquiler_vehiculo.fecha_fin', '>=', \Carbon\Carbon::now()->toDateString());
            })
            ->orderBy('marca.marca')
            ->orderBy('vehiculos.modelo')
            ->get();
    }

    /**
     * Obtiene los vehículos disponibles filtrados por un modelo específico (Query Builder Puro).
     */
    public static function obtenerDisponiblesPorModelo($modelo)
    {
        return DB::table('vehiculos')
            ->leftJoin('marca', 'vehiculos.marca', '=', 'marca.id_marca')
            ->select('vehiculos.id_vehiculo', 'vehiculos.modelo', 'vehiculos.placa', 'marca.marca as nombre_marca')
            ->where('vehiculos.status', 1)
            ->where('vehiculos.modelo', $modelo)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('alquiler_vehiculo')
                    ->whereColumn('alquiler_vehiculo.vehiculo_id', 'vehiculos.id_vehiculo')
                    ->where('alquiler_vehiculo.estatus', '>', 0)
                    ->where('alquiler_vehiculo.fecha_inicio', '<=', \Carbon\Carbon::now()->toDateString())
                    ->where('alquiler_vehiculo.fecha_fin', '>=', \Carbon\Carbon::now()->toDateString());
            })
            ->orderBy('vehiculos.placa')
            ->get();
    }

    /**
     * Busca un vehículo con su marca para usarlo en el selector de alquiler (Query Builder puro).
     */
    public static function buscarVehiculoParaSelect($id)
    {
        return DB::table('vehiculos')
            ->leftJoin('marca', 'vehiculos.marca', '=', 'marca.id_marca')
            ->select('vehiculos.id_vehiculo', 'vehiculos.modelo', 'vehiculos.placa', 'marca.marca as nombre_marca')
            ->where('vehiculos.id_vehiculo', $id)
            ->first();
    }

    /**
     * Registra un alquiler envolviéndolo en una transacción manual con commit/rollback (Query Builder puro).
     */
    public static function registrarAlquiler(array $datos)
    {
        try {
            DB::beginTransaction();

            // REGLA DE VALIDACIÓN CONTRA DOBLE ALQUILER (Estado físico)
            $estadoActual = DB::table('vehiculos')
                ->where('id_vehiculo', $datos['vehiculo_id'])
                ->value('status');

            if ($estadoActual !== 1) {
                throw new \Exception('El vehículo seleccionado ya se encuentra alquilado o no está disponible.');
            }

            // REGLA DE VALIDACIÓN CONTRA DOBLE RESERVA (Rango de fechas superpuesto)
            $overlapCount = DB::table('alquiler_vehiculo')
                ->where('vehiculo_id', $datos['vehiculo_id'])
                ->where('status', '>', 0)
                ->where('fecha_inicio', '<=', $datos['fecha_fin'])
                ->where('fecha_fin', '>=', $datos['fecha_inicio'])
                ->count();

            if ($overlapCount > 0) {
                throw new \Exception('El vehículo seleccionado ya cuenta con un alquiler activo o reserva programada para el rango de fechas solicitado.');
            }

            // Calcular duración en días
            $inicio = \Carbon\Carbon::parse($datos['fecha_inicio']);
            $fin = \Carbon\Carbon::parse($datos['fecha_fin']);
            $duracion_dias = $inicio->diffInDays($fin);
            if ($duracion_dias <= 0) {
                $duracion_dias = 1;
            }

            // Inserción directa en la tabla alquiler_vehiculo
            $id = DB::table('alquiler_vehiculo')->insertGetId([
                'vehiculo_id'       => $datos['vehiculo_id'],
                'nombre_cliente'    => $datos['nombre_cliente'],
                'apellido_cliente'  => $datos['apellido_cliente'],
                'cedula_cliente'    => $datos['cedula_cliente'],
                'telefono_cliente'  => $datos['telefono_cliente'],
                'fecha_inicio'      => $datos['fecha_inicio'],
                'fecha_fin'         => $datos['fecha_fin'],
                'duracion_dias'     => $duracion_dias,
                'costo_alquiler'    => $datos['costo_alquiler'] ?? 0.00,
                'descripcion'       => $datos['descripcion'] ?? null,
                'status'            => 1,
                'created_at'        => \Carbon\Carbon::now(),
                'updated_at'        => \Carbon\Carbon::now(),
            ]);

            // REGLA DE EXCLUSIVIDAD: Cambiar estado a "No Disponible"
            DB::table('vehiculos')
                ->where('id_vehiculo', $datos['vehiculo_id'])
                ->update([
                    'status'     => 2,
                    'estado'     => 'No Disponible',
                    'updated_at' => \Carbon\Carbon::now()
                ]);

            DB::commit();
            return [true, 'Alquiler registrado correctamente.', $id];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, $e->getMessage(), null];
        }
    }

    /**
     * Elimina lógicamente un alquiler envolviéndolo en una transacción manual.
     */
    public static function eliminarAlquiler($id)
    {
        try {
            DB::beginTransaction();

            // Obtener el ID del vehículo antes de eliminar
            $vehiculoId = DB::table('alquiler_vehiculo')
                ->where('id', $id)
                ->value('vehiculo_id');

            // Eliminación lógica del alquiler
            DB::table('alquiler_vehiculo')
                ->where('id', $id)
                ->update([
                    'status'     => 0,
                    'updated_at' => \Carbon\Carbon::now(),
                ]);

            // Retornar el estado del vehículo automáticamente a "Disponible"
            if ($vehiculoId) {
                DB::table('vehiculos')
                    ->where('id_vehiculo', $vehiculoId)
                    ->update([
                        'estado'     => 'Disponible',
                        'updated_at' => \Carbon\Carbon::now()
                    ]);
            }

            DB::commit();
            return [true, 'Alquiler eliminado correctamente.'];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, 'Error al eliminar alquiler: ' . $e->getMessage()];
        }
    }

    /**
     * Actualiza un alquiler de forma lógica y segura envolviéndolo en una transacción con commit/rollback.
     */
    public static function actualizarAlquiler($id, array $datos)
    {
        try {
            DB::beginTransaction();

            $inicio = \Carbon\Carbon::parse($datos['fecha_inicio']);
            $fin = \Carbon\Carbon::parse($datos['fecha_fin']);
            $duracion_dias = $inicio->diffInDays($fin);
            if ($duracion_dias <= 0) {
                $duracion_dias = 1;
            }

            DB::table('alquiler_vehiculo')
                ->where('id', $id)
                ->update([
                    'nombre_cliente'    => $datos['nombre_cliente'],
                    'apellido_cliente'  => $datos['apellido_cliente'],
                    'cedula_cliente'    => $datos['cedula_cliente'],
                    'telefono_cliente'  => $datos['telefono_cliente'],
                    'fecha_inicio'      => $datos['fecha_inicio'],
                    'fecha_fin'         => $datos['fecha_fin'],
                    'duracion_dias'     => $duracion_dias,
                    'costo_alquiler'    => $datos['costo_alquiler'] ?? 0.00,
                    'descripcion'       => $datos['descripcion'] ?? null,
                    'updated_at'        => \Carbon\Carbon::now(),
                ]);

            DB::commit();
            return [true, 'Alquiler actualizado correctamente.'];
        } catch (\Exception $e) {
            DB::rollBack();
            return [false, 'Error al actualizar alquiler: ' . $e->getMessage()];
        }
    }
}
