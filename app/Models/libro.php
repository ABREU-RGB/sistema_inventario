<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class libro extends Model
{
    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'autor',
        'año_publicacion',
        'genero',
        'idioma',
        'cantidad_stock',
        'estatus',
    ];

    public static function buscarLibros($buscar = null, $cantidad = 10)
{
    $query = DB::table('libros')->where('estatus', 1);


    if ($buscar) {
        
            $query->where(function ($q) use ($buscar) {
                $q->where('titulo', 'like', "%{$buscar}%")
                  ->orWhere('autor', 'like', "%{$buscar}%")
                  ->orWhere('genero', 'like', "%{$buscar}%")
                  ->orWhere('idioma', 'like', "%{$buscar}%");
            });

    }

    return $query->paginate($cantidad);
}


    /**
     * Selecciona un libro específico coincidiendo su llave primaria
     */
    public static function obtenerPorId($id)
    {
        return DB::table('libros')->where('id', $id)->first();
    }

    /**
     * Ejecuta una inserción masiva a la Base de datos
     * @param array $data Los datos del formulario del usuario
     */
    public static function crearLibro($data)
    {
        return DB::table('libros')->insert([
            'titulo' => $data['titulo'],
            'autor' => $data['autor'],
            'año_publicacion' => $data['año_publicacion'],
            'genero' => $data['genero'],
            'idioma' => $data['idioma'],
            'cantidad_stock' => $data['cantidad_stock'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Actualiza y sobrescribe variables de un registro
     */
    public static function actualizarLibro($id, $data)
    {
        return DB::table('libros')->where('id', $id)->update([
            'titulo' => $data['titulo'],
            'autor' => $data['autor'],
            'año_publicacion' => $data['año_publicacion'],
            'genero' => $data['genero'],
            'idioma' => $data['idioma'],
            'cantidad_stock' => $data['cantidad_stock'],
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Eliminación Lógica (Update). Se cambia el estatus a 0 en vez de ejecutar Delete() 
     * Esto protege préstamos anteriores que necesitan de este libro como constancia.
     */
    public static function eliminarLibro($id)
    {
        return DB::table('libros')->where('id', $id)->delete();
        return DB::table('libros')->where('id', $id)->update([
            'estatus' => 0,
            'updated_at' => Carbon::now()
        ]);
    }

    
    /** @use HasFactory<\Database\Factories\LibroFactory> */
    use HasFactory;
}
