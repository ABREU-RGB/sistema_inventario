<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class Alquiler_Vehiculo extends Model
{
    // Definimos la tabla que este modelo va a representar
    protected $table = 'alquiler_vehiculo';
    protected $primaryKey = 'id_alquiler_vehiculo';

    // Campos permitidos para asignación masiva (aunque usaremos Query Builder estricto)
    protected $fillable = ['usuario_id', 'subtotal', 'iva', 'total', 'fecha_inicio', 'fecha_fin', 'descripcion', 'estatus'];

    /**
     * Obtiene listas de estudiantes y libros activos.
     * Ideal para llenar los selects o data lists en el frontend.
     */
    public static function obtenerTodos(): array
    {
        $clientes = DB::table('users')->select('id', 'name')->get();
        $vehiculos = DB::table('vehiculos')->select('id_vehiculo', 'modelo', 'placa', 'color', 'serial', 'precio_por_hora')
            ->where('status', 1)
            ->get();
        return [$clientes, $vehiculos];
    }

    /**
     * Busca clientes para el formulario de alquiler.
     * Devuelve los últimos 5 si no hay término, o hasta 15 coincidencias.
     */
    public static function buscarClientes(?string $term = null)
    {
        $query = DB::table('users')->select('id', 'name as text');

        if ($term) {
            $query->where('name', 'LIKE', "%{$term}%")->limit(15);
        } else {
            $query->orderBy('id', 'desc')->limit(5);
        }

        return $query->get();
    }

    /**
     * Busca vehículos para el formulario de alquiler.
     * Solo retorna unidades activas.
     */
    public static function buscarVehiculos(?string $term = null)
    {
        $query = DB::table('vehiculos')
            ->select('id_vehiculo as id', DB::raw("CONCAT(modelo, ' - ', placa, ' - ', color) as text"), 'precio_por_hora')
            ->where('status', 1);

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('modelo', 'LIKE', "%{$term}%")
                    ->orWhere('placa', 'LIKE', "%{$term}%")
                    ->orWhere('color', 'LIKE', "%{$term}%")
                    ->orWhere('serial', 'LIKE', "%{$term}%");
            })->limit(15);
        } else {
            $query->orderBy('id_vehiculo', 'desc')->limit(5);
        }

        return $query->get();
    }

    /**
     * [OPTIMIZADO] Muestra los datos en la tabla principal (Index).
     * Nota para la clase: Se eliminó el "JOIN" pesado con "GROUP BY". En su lugar,
     * usamos una "Subconsulta" (selectRaw) para sumar la cantidad de libros. 
     * Esto hace que la base de datos no se sature al cargar la tabla.
     */
    public static function mostrarDatos($buscar = null, $fecha_inicio = null, $fecha_fin = null): array
    {
        $query = DB::table('alquiler_vehiculo')
            ->join('users', 'alquiler_vehiculo.usuario_id', '=', 'users.id')
            ->select(
                'alquiler_vehiculo.id_alquiler_vehiculo as id',
                'users.name',
                'users.id as user_id',
                'alquiler_vehiculo.fecha_inicio',
                'alquiler_vehiculo.fecha_fin',
                'alquiler_vehiculo.descripcion',
                'alquiler_vehiculo.subtotal',
                'alquiler_vehiculo.iva',
                'alquiler_vehiculo.total',
                'alquiler_vehiculo.estatus',
                'alquiler_vehiculo.created_at'
            )
            ->whereIn('alquiler_vehiculo.estatus', [1, 2]); // 1: Activo, 2: Entregado

        // Filtros de búsqueda dinámica
        if ($buscar) {
            $query->where('users.name', 'like', "%{$buscar}%");
        }
        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('alquiler_vehiculo.created_at', [$fecha_inicio, $fecha_fin]);
        }

        $query->orderBy('alquiler_vehiculo.id_alquiler_vehiculo', 'desc');

        // Paginamos de 10 en 10
        $resultado = $query->paginate(10);

        // Obtenemos los detalles de los alquileres que se están mostrando
        $vehiculos = self::obtenerDetalles($resultado->pluck('id')->toArray())->groupBy('id_alquiler_vehiculo');

        return [$resultado, $vehiculos];
    }


    /**
     * [NUEVA LÓGICA] Verifica el stock de un libro y devuelve un mensaje exacto.
     * Retorna un arreglo: [boolean (¿hay stock?), string (Mensaje de error exacto)]
     */
    private static function verificarStatusVehiculo(int $id_vehiculo): array
    {
        // 1. Buscamos el vehiculo específico en la tabla real usada por el FK
        $vehiculo = DB::table('vehiculos')
            ->select('placa', 'status')
            ->where('id_vehiculo', $id_vehiculo)
            ->first();

        // 2. Si el vehiculo no existe (por si acaso)
        if (!$vehiculo) {
            return [false, "Error: El vehiculo seleccionado no se encuentra en el sistema."];
        }

        // 3. Verificamos si está activo y disponible
        if ($vehiculo->status != 1) {
            return [
                false,
                "Vehiculo no disponible para alquiler '<b>{$vehiculo->placa}</b>'"
            ];
        }

        // 4. Todo está bien
        return [true, "OK"];
    }

    /**
     * Registra un nuevo préstamo y descuenta el stock usando Transacciones.
     * Nota para la clase: Las transacciones (beginTransaction) aseguran que si un 
     * paso falla (ej. no hay stock de un libro), todo se cancela (rollBack) y no se 
     * guardan datos a medias en la base de datos.
     */
    public static function crear(array $validate): array

    {
        try {
            DB::beginTransaction(); // Iniciamos la transacción

            // 1. Insertamos el préstamo principal y capturamos su ID
            $alquiler_vehiculo = DB::table('alquiler_vehiculo')->insertGetId([
                'usuario_id' => $validate['usuario_id'] ?? $validate['id_cliente'] ?? $validate['estudiante_id'] ?? null,
                'fecha_inicio' => $validate['fecha_inicio'],
                'fecha_fin' => $validate['fecha_fin'],
                'descripcion' => $validate['descripcion'] ?? "Sin Descripcion",
                'subtotal' => $validate['subtotal'],
                'iva' => $validate['iva'],
                'total' => $validate['total'],
                'estatus' => 1,
                'created_at' => now(),
            ]);

            // 2. Recorremos el arreglo de libros solicitados
            foreach ($validate['vehiculos'] as $vehiculoData) {

                // Verificamos el stock usando nuestra nueva función detallada
                [$hayStock, $mensajeError] = self::verificarStatusVehiculo($vehiculoData['id_vehiculo']);

                // Si falla el stock, abortamos todo y mandamos el error exacto a la vista
                if (!$hayStock) {
                    DB::rollBack();
                    return [false, $mensajeError];
                }

                // 3. Si hay stock, insertamos el detalle del préstamo
                DB::table('detalle_alquiler_vehiculo')->insert([
                    'id_alquiler_vehiculo' => $vehiculoData['id_alquiler_vehiculo'] ?? $alquiler_vehiculo,
                    'id_vehiculo' => $vehiculoData['id_vehiculo'],
                    'horas' => $vehiculoData['horas'] ?? 1,
                    'subtotal_vehiculo' => isset($vehiculoData['subtotal_vehiculo']) ? $vehiculoData['subtotal_vehiculo'] : 0,
                    'iva_vehiculo' => isset($vehiculoData['iva_vehiculo']) ? $vehiculoData['iva_vehiculo'] : 0,
                    'total_vehiculo' => isset($vehiculoData['total_vehiculo']) ? $vehiculoData['total_vehiculo'] : 0,
                    'estatus' => 1,
                    'created_at' => now(),
                ]);

                // 4. Marcamos el vehículo como reservado en la tabla real
                DB::table('vehiculos')
                    ->where('id_vehiculo', $vehiculoData['id_vehiculo'])
                    ->update([
                        'status' => 2,
                        'updated_at' => now()
                    ]);
            }

            DB::commit(); // Confirmamos todos los cambios en la BD
            return [true, 'Alquiler registrado con éxito.'];
        } catch (Exception $e) {
            DB::rollBack();
            return [false, 'Error interno del sistema: ' . $e->getMessage()];
        }
    }

    /**
     * Sincroniza los cambios al editar un préstamo. 
     * Si se quitan libros, se devuelve el stock. Si se agregan, se descuenta.
     */


    public static function actualizar(array $validate, int $id)
    {
        try {
            DB::beginTransaction();

            // Actualizamos la cabecera del alquiler
            DB::table('alquiler_vehiculo')
                ->where('id_alquiler_vehiculo', $id)
                ->update([
                    'usuario_id'  => $validate['id_cliente'],
                    'fecha_inicio' => $validate['fecha_inicio'],
                    'fecha_fin'    => $validate['fecha_fin'],
                    'descripcion'  => $validate['descripcion'] ?? 'Sin Descripción',
                    'subtotal'     => $validate['subtotal'],
                    'iva'          => $validate['iva'],
                    'total'        => $validate['total'],
                    'updated_at'   => now(),
                ]);

            $detallesActivos = DB::table('detalle_alquiler_vehiculo')
                ->where('id_alquiler_vehiculo', $id)
                ->where('estatus', 1)
                ->get();

            $vehiculosFormulario = collect($validate['vehiculos']);
            $idsFormulario = $vehiculosFormulario->pluck('id_vehiculo')->toArray();

            // Eliminamos los vehículos que el usuario quitó del formulario
            foreach ($detallesActivos as $activo) {
                if (!in_array($activo->id_vehiculo, $idsFormulario)) {
                    DB::table('detalle_alquiler_vehiculo')
                        ->where('id_detalle_alquiler_vehiculo', $activo->id_detalle_alquiler_vehiculo)
                        ->update(['estatus' => 0, 'updated_at' => now()]);

                    DB::table('vehiculos')
                        ->where('id_vehiculo', $activo->id_vehiculo)
                        ->update(['status' => 1, 'updated_at' => now()]);
                }
            }

            // Procesamos los vehículos que el usuario dejó en el formulario
            foreach ($vehiculosFormulario as $vehiculoData) {
                $id_vehiculo = $vehiculoData['id_vehiculo'];
                $detalleExistente = $detallesActivos->firstWhere('id_vehiculo', $id_vehiculo);

                if ($detalleExistente) {
                    // Si el vehículo ya estaba en el alquiler, solo actualizamos valores totales.
                    DB::table('detalle_alquiler_vehiculo')
                        ->where('id_detalle_alquiler_vehiculo', $detalleExistente->id_detalle_alquiler_vehiculo)
                        ->update([
                            'horas'             => $vehiculoData['horas'] ?? 1,
                            'subtotal_vehiculo' => $vehiculoData['subtotal_vehiculo'] ?? 0,
                            'iva_vehiculo'      => $vehiculoData['iva_vehiculo'] ?? 0,
                            'total_vehiculo'    => $vehiculoData['total_vehiculo'] ?? 0,
                            'updated_at'        => now(),
                        ]);

                    DB::table('vehiculos')
                        ->where('id_vehiculo', $id_vehiculo)
                        ->update(['status' => 2, 'updated_at' => now()]);
                } else {
                    // Si es un vehículo nuevo en este alquiler, verificamos stock e insertamos detalle.
                    [$hayStock, $mensajeError] = self::verificarStatusVehiculo($id_vehiculo);
                    if (!$hayStock) {
                        DB::rollBack();
                        return [false, $mensajeError];
                    }

                    DB::table('detalle_alquiler_vehiculo')->insert([
                        'id_alquiler_vehiculo' => $id,
                        'id_vehiculo'          => $id_vehiculo,
                        'horas'                => $vehiculoData['horas'] ?? 1,
                        'subtotal_vehiculo'    => $vehiculoData['subtotal_vehiculo'] ?? 0,
                        'iva_vehiculo'         => $vehiculoData['iva_vehiculo'] ?? 0,
                        'total_vehiculo'       => $vehiculoData['total_vehiculo'] ?? 0,
                        'estatus'              => 1,
                        'created_at'           => now()
                    ]);

                    DB::table('vehiculos')
                        ->where('id_vehiculo', $id_vehiculo)
                        ->update(['status' => 2, 'updated_at' => now()]);
                }
            }

            DB::commit();
            return [true, 'Alquiler actualizado con éxito.'];
        } catch (Exception $e) {
            DB::rollBack();
            return [false, 'Error interno del sistema: ' . $e->getMessage()];
        }
    }


    /**
     * Anula el préstamo (Borrado Lógico) y devuelve TODOS los libros al inventario.
     */
    public static function eliminar(int $id): array
    {
        try {
            DB::beginTransaction();
            $prestamo = DB::table('alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->first();

            if (!$prestamo || $prestamo->estatus == 0) {
                return [false, 'Este préstamo ya no existe o ya fue anulado.'];
            }

            $detalles = DB::table('detalle_alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->get();
            foreach ($detalles as $d) {
                DB::table('vehiculos')->where('id_vehiculo', $d->id_vehiculo)->update([
                    'status' => 1,
                    'updated_at' => now()
                ]);
            }

            DB::table('detalle_alquiler_vehiculo')
                ->where('id_alquiler_vehiculo', $id)
                ->update(['estatus' => 0, 'updated_at' => now()]);

            DB::table('alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->update(['estatus' => 0, 'updated_at' => now()]);

            DB::commit();
            return [true, 'Alquiler anulado con exito!.'];
        } catch (Exception $e) {
            DB::rollBack();
            return [false, 'Error al anular: ' . $e->getMessage()];
        }
    }

    /**
     * Retorna el listado de libros (título, autor, cantidad) para ver en el modal.
     */
    public static function obtenerDetalles(int|array $id_alquiler_vehiculo)
    {
        // Forzamos a que siempre sea un arreglo para el whereIn
        $ids = (array) $id_alquiler_vehiculo;

        return DB::table('detalle_alquiler_vehiculo')
            ->join('vehiculos', 'detalle_alquiler_vehiculo.id_vehiculo', '=', 'vehiculos.id_vehiculo')
            ->select(
                'detalle_alquiler_vehiculo.id_alquiler_vehiculo',
                'detalle_alquiler_vehiculo.id_vehiculo',
                'vehiculos.modelo',
                'vehiculos.placa',
                'vehiculos.color',
                'vehiculos.serial',
                'vehiculos.precio_por_hora',
                'detalle_alquiler_vehiculo.subtotal_vehiculo',
                'detalle_alquiler_vehiculo.iva_vehiculo',
                'detalle_alquiler_vehiculo.total_vehiculo',
                'detalle_alquiler_vehiculo.estatus'
            )
            ->whereIn('detalle_alquiler_vehiculo.id_alquiler_vehiculo', $ids)
            ->whereIn('detalle_alquiler_vehiculo.estatus', [1, 2])
            ->get();
    }

    /**
     * Marca el préstamo como finalizado (Entregado) y devuelve los ejemplares al stock.
     */
    public static function entregarPrestamo(int $id): array
    {
        try {
            DB::beginTransaction();
            $prestamo = DB::table('alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->first();

            if (!$prestamo || $prestamo->estatus != 1) {
                return [false, 'El préstamo no se encuentra en un estado válido para ser entregado.'];
            }

            $detalles = DB::table('detalle_alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->get();
            foreach ($detalles as $d) {
                DB::table('vehiculos')->where('id_vehiculo', $d->id_vehiculo)->update([
                    'status' => 1,
                    'updated_at' => now()
                ]);
            }

            DB::table('alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->update(['estatus' => 2, 'updated_at' => now()]);
            DB::table('detalle_alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->update(['estatus' => 2, 'updated_at' => now()]);

            DB::commit();
            return [true, 'Los vehiculos estan devueltos a la biblioteca exitosamente.'];
        } catch (Exception $e) {
            DB::rollBack();
            return [false, 'Error al procesar la entrega: ' . $e->getMessage()];
        }
    }

    /**
     * Obtiene los datos de un préstamo específico para cargar el formulario de edición.
     */
    public static function obtenerDatosEdicion(int $id): array

    {

        $data = DB::table('alquiler_vehiculo')->where('id_alquiler_vehiculo', $id)->first();
        if (!$data) throw new Exception("El registro del préstamo no fue encontrado.");

        $detalleVehiculos = DB::table('detalle_alquiler_vehiculo')
            ->join('vehiculos', 'detalle_alquiler_vehiculo.id_vehiculo', '=', 'vehiculos.id_vehiculo')
            ->select(
                'detalle_alquiler_vehiculo.*',
                'vehiculos.modelo',
                'vehiculos.placa',
                'vehiculos.color',
                'vehiculos.serial',
                'vehiculos.precio_por_hora'
            )
            ->where('detalle_alquiler_vehiculo.id_alquiler_vehiculo', $id)
            ->where('detalle_alquiler_vehiculo.estatus', 1)
            ->get();

        return [$data, $detalleVehiculos];
    }
}
