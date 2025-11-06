<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Exception;

class Prestamo extends Model
{
    protected $table = 'prestamo_libro';

    protected $fillable =[
        'usuario_id',
        'fecha_inicio',
        'fecha_fin',
        'descripcion',
        'estatus',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }


    public static function obtenerTodos()
    {

        $estudiantes = User::select('id','name')->get();
        $libros = libro::select('id','titulo', 'autor')->get();

        return [$estudiantes, $libros];
    }

    public static function showData($buscar = null)
    {
        $data = DB::table('prestamo_libro')
            ->join('users', 'prestamo_libro.usuario_id', '=', 'users.id')
            ->join('detalle_prestamo', 'prestamo_libro.id', '=', 'detalle_prestamo.prestamo_id')
            ->select(
                'prestamo_libro.id', 
                'users.name', 
                'users.id as user_id',
                DB::raw('SUM(detalle_prestamo.cantidad) as cantidad'),
                'prestamo_libro.fecha_inicio', 
                'prestamo_libro.fecha_fin', 
                'prestamo_libro.descripcion', 
                'prestamo_libro.estatus'
            )
            ->groupBy(
                'prestamo_libro.id',
                'users.name',
                'users.id',
                'prestamo_libro.fecha_inicio',
                'prestamo_libro.fecha_fin',
                'prestamo_libro.descripcion',
                'prestamo_libro.estatus'
            )  
            ->where('prestamo_libro.estatus', 1);

        if($buscar){
            $data->where('users.name', 'like', "%{$buscar}%");
        }

        $resultado = $data->paginate(10);

        // Recuperamos los IDs de los préstamos
        $prestamo_ids = $resultado->pluck('id');

        // Recuperamos los libros agrupados por préstamo
        $libros = self::details($prestamo_ids)->groupBy('prestamo_id');

        return [$resultado, $libros];
    }

        //Funcion para verificar el stock de los libros
    private static function verificarStock($cantidad, $idLibro){
        $cantidad = DB::table('libros')
            ->where('id', $idLibro)
            ->where('cantidad_stock', '>=', $cantidad)
            ->first();

        if(!$cantidad){
            return false;
        }

        return true;
    }
    public static function guardarPrestamo($validate){
        try
        {
            DB::beginTransaction();

            $prestamo_id = DB::table('prestamo_libro')->insertGetId([
                'usuario_id' => $validate['estudiante_id'],
                'fecha_inicio' => $validate['fecha_inicio'],
                'fecha_fin' => $validate['fecha_fin'],
                'descripcion' => $validate['descripcion'] ?? "Sin Descripcion",
                'estatus' => 1,
            ]);
            
            $libros_colletion = $validate['libros'];

            foreach ($libros_colletion as $libroData) {
                //Inserta los libros en la tabla detalle_prestamo
                //verificamos si hay la cantidad de libros disponibles

                if(!self::verificarStock($libroData['cantidad'], $libroData['libro_id'])){
                    DB::rollBack();
                    return [false, 'No hay suficientes libros disponibles'];
                }


                DB::table('detalle_prestamo')->insert([
                    'prestamo_id' => $prestamo_id,
                    'libro_id' => $libroData['libro_id'],
                    'cantidad' => $libroData['cantidad'],
                ]);

                //restamos al stock
                DB::table('libros')
                    ->where('id', $libroData['libro_id'])->decrement('cantidad_stock', $libroData['cantidad']);

            }

            DB::commit();

            return [true, 'Prestamo guardado correctamente'];
        }
        catch(Exception $e)
        {
            DB::rollBack();
            
            return [false, 'Error al guardar el prestamo'. $e->getMessage()];
        }
    }

    public static function updatePrestamo($validate, $id)
    {
        try 
        {
            DB::beginTransaction();

            DB::table('prestamo_libro')
                ->where('id', $id)
                ->update([
                    'usuario_id'    => $validate['estudiante_id'],
                    'fecha_inicio'  => $validate['fecha_inicio'],
                    'fecha_fin'     => $validate['fecha_fin'],
                    'descripcion'   => $validate['descripcion'] ?? "Sin Descripción",
                ]);

            $detallesActuales = DB::table('detalle_prestamo')
                ->where('prestamo_id', $id)
                ->pluck('id', 'libro_id')
                ->toArray();

            $librosNuevos = $validate['libros'];
            $librosNuevosIds = [];

            foreach ($librosNuevos as $libroData) 
            {
                $libro_id = $libroData['libro_id'];
                $cantidad = $libroData['cantidad'];
                $librosNuevosIds[] = $libro_id;

                if (isset($detallesActuales[$libro_id])) 
                {
                    DB::table('detalle_prestamo')
                        ->where('id', $detallesActuales[$libro_id])
                        ->update(['cantidad' => $cantidad]);
                } 
                else 
                {
                    DB::table('detalle_prestamo')->insert([
                        'prestamo_id' => $id,
                        'libro_id'    => $libro_id,
                        'cantidad'    => $cantidad,
                    ]);
                }
            }

            DB::table('detalle_prestamo')
                ->where('prestamo_id', $id)
                ->whereNotIn('libro_id', $librosNuevosIds)
                ->delete();

            DB::commit();

            return [true, 'Préstamo actualizado correctamente'];
        } 
        catch (Exception $e) 
        {
            DB::rollBack();
            return [false, 'Error al actualizar el préstamo: ' . $e->getMessage()];
        }
    }

    public static function details($prestamo_id)
    {

        $libros = DB::table('detalle_prestamo')
        ->join('libros', 'detalle_prestamo.libro_id', '=', 'libros.id')
        ->select(
            'detalle_prestamo.prestamo_id', // ← IMPORTANTE: agregar esta columna
            'libros.titulo',
            'libros.autor',
            'detalle_prestamo.cantidad'
        )
        ->whereIn('detalle_prestamo.prestamo_id', $prestamo_id) // ← Usar whereIn
        ->get();

    return $libros;
    }


}
