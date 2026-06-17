<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class Prestamo extends Model
{
    // Definimos la tabla que este modelo va a representar
    protected $table = 'prestamo_libro';

    // Campos permitidos para asignación masiva (aunque usaremos Query Builder estricto)
    protected $fillable = ['usuario_id', 'fecha_inicio', 'fecha_fin', 'descripcion', 'estatus'];

    /**
     * Obtiene listas de estudiantes y libros activos.
     * Ideal para llenar los selects o data lists en el frontend.
     */
    public static function obtenerTodos(): array
    {
        $estudiantes = DB::table('users')->select('id', 'name')->get();
        $libros = DB::table('libros')->select('id', 'titulo', 'autor')->where('estatus', 1)->get();
        return [$estudiantes, $libros];
    }

    /**
     * [OPTIMIZADO] Muestra los datos en la tabla principal (Index).
     * Nota para la clase: Se eliminó el "JOIN" pesado con "GROUP BY". En su lugar,
     * usamos una "Subconsulta" (selectRaw) para sumar la cantidad de libros. 
     * Esto hace que la base de datos no se sature al cargar la tabla.
     */
    public static function mostrarDatos($buscar = null, $fecha_inicio = null, $fecha_fin = null): array
    {
        $query = DB::table('prestamo_libro')
            ->join('users', 'prestamo_libro.usuario_id', '=', 'users.id')
            ->select(
                'prestamo_libro.id', 
                'users.name', 
                'users.id as user_id',
                // Subconsulta optimizada para contar los libros de este préstamo específico
                DB::raw('(SELECT SUM(cantidad) FROM detalle_prestamo WHERE prestamo_id = prestamo_libro.id AND estatus IN (1,2)) as cantidad'),
                'prestamo_libro.fecha_inicio', 
                'prestamo_libro.fecha_fin',
                'prestamo_libro.descripcion', 
                'prestamo_libro.estatus', 
                'prestamo_libro.created_at'
            )
            ->whereIn('prestamo_libro.estatus', [1, 2]); // 1: Activo, 2: Entregado

        // Filtros de búsqueda dinámica
        if ($buscar) {
            $query->where('users.name', 'like', "%{$buscar}%");
        }
        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('prestamo_libro.created_at', [$fecha_inicio, $fecha_fin]);
        }

        $query->orderBy('prestamo_libro.id', 'desc');

        // Paginamos de 10 en 10
        $resultado = $query->paginate(10);
        
        // Obtenemos los detalles (libros) solo de los 10 préstamos que se están mostrando
        $libros = self::obtenerDetalles($resultado->pluck('id')->toArray())->groupBy('prestamo_id');

        return [$resultado, $libros];
    }

    /**
     * [OPTIMIZADO] Genera la data limpia para los reportes en PDF y Excel.
     */
    public static function reporte($fecha_inicio = null, $fecha_fin = null)
    {
        $query = DB::table('prestamo_libro')
            ->join('users', 'prestamo_libro.usuario_id', '=', 'users.id')
            ->select(
                'prestamo_libro.id', 
                'users.name',
                // Misma subconsulta optimizada
                DB::raw('(SELECT SUM(cantidad) FROM detalle_prestamo WHERE prestamo_id = prestamo_libro.id AND estatus IN (1,2)) as cantidad'),
                'prestamo_libro.fecha_inicio', 
                'prestamo_libro.fecha_fin',
                'prestamo_libro.estatus', 
                'prestamo_libro.created_at'
            )
            ->whereIn('prestamo_libro.estatus', [1, 2]);

        if ($fecha_inicio && $fecha_fin) {
            $query->whereBetween('prestamo_libro.created_at', [$fecha_inicio, $fecha_fin]);
        }
        
        return $query->get();
    }

    /**
     * [NUEVA LÓGICA] Verifica el stock de un libro y devuelve un mensaje exacto.
     * Retorna un arreglo: [boolean (¿hay stock?), string (Mensaje de error exacto)]
     */
    private static function verificarStockExacto(int $cantidadRequerida, int $idLibro): array
    {
        // 1. Buscamos el libro específico
        $libro = DB::table('libros')
            ->select('titulo', 'cantidad_stock')
            ->where('id', $idLibro)
            ->first();

        // 2. Si el libro no existe (por si acaso)
        if (!$libro) {
            return [false, "Error: El libro seleccionado no se encuentra en el sistema."];
        }

        // 3. Verificamos la matemática: ¿Lo que pide es mayor a lo que hay?
        if ($cantidadRequerida > $libro->cantidad_stock) {
            return [
                false, 
                "Stock insuficiente para el libro '<b>{$libro->titulo}</b>'. <br>Stock actual disponible: <b>{$libro->cantidad_stock}</b>."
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
            $prestamo_id = DB::table('prestamo_libro')->insertGetId([
                'usuario_id' => $validate['estudiante_id'],
                'fecha_inicio' => $validate['fecha_inicio'],
                'fecha_fin' => $validate['fecha_fin'],
                'descripcion' => $validate['descripcion'] ?? "Sin Descripcion",
                'estatus' => 1,
                'created_at' => now(), 
                'updated_at' => now(),
            ]);
            
            // 2. Recorremos el arreglo de libros solicitados
            foreach ($validate['libros'] as $libroData) {
                
                // Verificamos el stock usando nuestra nueva función detallada
                [$hayStock, $mensajeError] = self::verificarStockExacto($libroData['cantidad'], $libroData['libro_id']);
                
                // Si falla el stock, abortamos todo y mandamos el error exacto a la vista
                if (!$hayStock) {
                    DB::rollBack();
                    return [false, $mensajeError];
                }

                // 3. Si hay stock, insertamos el detalle del préstamo
                DB::table('detalle_prestamo')->insert([
                    'prestamo_id' => $prestamo_id,
                    'libro_id' => $libroData['libro_id'],
                    'cantidad' => $libroData['cantidad'],
                    'estatus' => 1,
                    'created_at' => now(), 
                    'updated_at' => now(),
                ]);

                // 4. Descontamos el stock físico del inventario de libros
                DB::table('libros')
                    ->where('id', $libroData['libro_id'])
                    ->decrement('cantidad_stock', $libroData['cantidad']);
            }

            DB::commit(); // Confirmamos todos los cambios en la BD
            return [true, 'Préstamo registrado con éxito.'];

        } catch (Exception $e) {
            DB::rollBack();
            return [false, 'Error interno del sistema: ' . $e->getMessage()];
        }
    }

    /**
     * Sincroniza los cambios al editar un préstamo. 
     * Si se quitan libros, se devuelve el stock. Si se agregan, se descuenta.
     */






    public static function actualizar($validate, $id)
    {
        try {
            // Iniciamos una transacción de base de datos.
            DB::beginTransaction();

            // BLOQUE 1: ACTUALIZACIÓN DE DATOS PRINCIPALES
            DB::table('prestamo_libro')
                ->where('id', $id)
                ->update([
                    'usuario_id'    => $validate['estudiante_id'],
                    'fecha_inicio'  => $validate['fecha_inicio'],
                    'fecha_fin'     => $validate['fecha_fin'],
                    'descripcion'   => $validate['descripcion'] ?? "Sin Descripción",
                    'updated_at'    => now(),
                ]);

            // Se obtienen SOLO los libros activos actualmente en este préstamo
            $detallesActivos = DB::table('detalle_prestamo')
                ->where('prestamo_id', $id)
                ->where('estatus', 1)
                ->get();

            // Convertimos los libros que vienen del formulario a una colección
            $librosFormulario = collect($validate['libros']);

            // Extraemos solo los IDs de los libros que el usuario dejó en el formulario
            $idsFormulario = $librosFormulario->pluck('libro_id')->toArray();

            // 1. RECORREMOS PARA ELIMINAR LOS QUE YA NO ESTÁN EN EL FORMULARIO
            foreach ($detallesActivos as $activo) {
                if (!in_array($activo->libro_id, $idsFormulario)) {
                    // Libro quitado. Lo pasamos a 0 y devolvemos stock.
                    DB::table('detalle_prestamo')->where('id', $activo->id)->update([
                        'estatus' => 0,
                        'updated_at' => now() 
                    ]);
                        
                    DB::table('libros')->where('id', $activo->libro_id)->increment('cantidad_stock', $activo->cantidad);
                }
            }

            // 2. PROCESAR LOS LIBROS QUE VIENEN EN EL FORMULARIO
            foreach ($librosFormulario as $libroData) {
                $libro_id = $libroData['libro_id'];
                $nuevaCantidad = $libroData['cantidad'];

                // Verificamos si el libro ya estaba activo en el préstamo
                $detalleExistente = $detallesActivos->firstWhere('libro_id', $libro_id);

                if ($detalleExistente) {
                    // CASO A: EL LIBRO YA ESTABA EN EL PRÉSTAMO.
                    // RESTAURAMOS EL IF: Solo hacemos el cambio histórico si la cantidad es diferente.
                    if ($detalleExistente->cantidad != $nuevaCantidad) {
                        
                        // 1. Desactivamos el registro viejo (estatus = 0)
                        DB::table('detalle_prestamo')->where('id', $detalleExistente->id)->update([
                            'estatus' => 0,
                            'updated_at' => now()
                        ]);

                        // 2. Devolvemos TODO el stock que tenía ese registro viejo
                        DB::table('libros')->where('id', $libro_id)->increment('cantidad_stock', $detalleExistente->cantidad);

                        // 3. Verificamos si hay stock para la NUEVA cantidad
                        [$hayStock, $mensajeError] = self::verificarStockExacto($nuevaCantidad, $libro_id);

                        if (!$hayStock) {
                            DB::rollBack(); 
                            return [false, $mensajeError]; 
                        }

                        // 4. Insertamos un NUEVO registro con la nueva cantidad
                        DB::table('detalle_prestamo')->insert([
                            'prestamo_id' => $id,
                            'libro_id'    => $libro_id,
                            'cantidad'    => $nuevaCantidad,
                            'estatus'     => 1,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);

                        // 5. Descontamos la nueva cantidad del inventario principal
                        DB::table('libros')->where('id', $libro_id)->decrement('cantidad_stock', $nuevaCantidad);
                    }
                } else {
                    // CASO B: EL LIBRO ES COMPLETAMENTE NUEVO EN ESTE PRÉSTAMO.
                    
                    [$hayStock, $mensajeError] = self::verificarStockExacto($nuevaCantidad, $libro_id);

                    if (!$hayStock) {
                        DB::rollBack();
                        return [false, $mensajeError];
                    }

                    // Insertamos el nuevo libro
                    DB::table('detalle_prestamo')->insert([
                        'prestamo_id' => $id,
                        'libro_id'    => $libro_id,
                        'cantidad'    => $nuevaCantidad,
                        'estatus'     => 1, 
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);

                    // Descontamos el stock
                    DB::table('libros')->where('id', $libro_id)->decrement('cantidad_stock', $nuevaCantidad);
                }
            }

            DB::commit();
            return [true, 'Préstamo actualizado correctamente.'];

        } catch (Exception $e) {
            DB::rollBack();
            return [false, 'Error al actualizar el préstamo: ' . $e->getMessage()];
        }
    }

    









    




    /**
     * Anula el préstamo (Borrado Lógico) y devuelve TODOS los libros al inventario.
     */
    public static function eliminar(int $id): array
    {
        try {
            DB::beginTransaction();
            $prestamo = DB::table('prestamo_libro')->where('id', $id)->first();
            
            if (!$prestamo || $prestamo->estatus == 0) {
                return [false, 'Este préstamo ya no existe o ya fue anulado.'];
            }

            // Buscamos todos los libros de este préstamo y devolvemos el stock
            $detalles = DB::table('detalle_prestamo')->where('prestamo_id', $id)->where('estatus', 1)->get();
            foreach ($detalles as $d) {
                DB::table('libros')->where('id', $d->libro_id)->increment('cantidad_stock', $d->cantidad);
            }

            // "Eliminamos" lógicamente (estatus 0) el préstamo y sus detalles
            DB::table('prestamo_libro')->where('id', $id)->update(['estatus' => 0, 'updated_at' => now()]);
            DB::table('detalle_prestamo')->where('prestamo_id', $id)->update(['estatus' => 0, 'updated_at' => now()]);

            DB::commit();
            return [true, 'Préstamo anulado y stock devuelto al inventario.'];
        } catch (Exception $e) {
            DB::rollBack(); 
            return [false, 'Error al anular: ' . $e->getMessage()];
        }
    }

    /**
     * Retorna el listado de libros (título, autor, cantidad) para ver en el modal.
     */
    public static function obtenerDetalles(int|array $prestamo_id)
    {
        // Forzamos a que siempre sea un arreglo para el whereIn
        $ids = (array) $prestamo_id;

        return DB::table('detalle_prestamo')
            ->join('libros', 'detalle_prestamo.libro_id', '=', 'libros.id')
            ->select(
                'detalle_prestamo.prestamo_id',
                'libros.titulo',
                'libros.autor',
                'detalle_prestamo.cantidad'
            )
            ->whereIn('detalle_prestamo.prestamo_id', $ids)
            ->whereIn('detalle_prestamo.estatus', [1, 2])
            ->get();
    }

    /**
     * Marca el préstamo como finalizado (Entregado) y devuelve los ejemplares al stock.
     */
    public static function entregarPrestamo(int $id): array
    {
        try {
            DB::beginTransaction();
            $prestamo = DB::table('prestamo_libro')->where('id', $id)->first();
            
            if (!$prestamo || $prestamo->estatus != 1) {
                return [false, 'El préstamo no se encuentra en un estado válido para ser entregado.'];
            }

            // Devolvemos los libros al inventario
            $detalles = DB::table('detalle_prestamo')->where('prestamo_id', $id)->where('estatus', 1)->get();
            foreach ($detalles as $d) {
                DB::table('libros')->where('id', $d->libro_id)->increment('cantidad_stock', $d->cantidad);
            }

            // Cambiamos el estatus a 2 (Entregado)
            DB::table('prestamo_libro')->where('id', $id)->update(['estatus' => 2, 'updated_at' => now()]);
            DB::table('detalle_prestamo')->where('prestamo_id', $id)->where('estatus', 1)->update(['estatus' => 2, 'updated_at' => now()]);

            DB::commit();
            return [true, 'Los libros fueron devueltos a la biblioteca exitosamente.'];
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
        $data = DB::table('prestamo_libro')->where('id', $id)->first();
        if (!$data) throw new Exception("El registro del préstamo no fue encontrado.");

        $detalleLibros = DB::table('detalle_prestamo')
            ->join('libros', 'detalle_prestamo.libro_id', '=', 'libros.id')
            ->select('detalle_prestamo.*', 'libros.titulo', 'libros.autor')
            ->where('detalle_prestamo.prestamo_id', $id)
            ->where('detalle_prestamo.estatus', 1)
            ->get();

        return [$data, $detalleLibros];
    }
}