<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Cliente extends Model
{
    protected $table = 'clientes';
    
    protected $fillable = [
        'nombre',
        'apellido',
        'cedula',
        'telefono',
        'direccion',
        'email',
        'status',
    ];

    /**
     * Busca clientes paginados por coincidencia en nombre, apellido, cédula o email.
     */
    public static function buscarClientes($buscar = null, $porPagina = 10)
    {
        $query = DB::table('clientes');

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('apellido', 'like', "%{$buscar}%")
                  ->orWhere('cedula', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        return $query->orderBy('id', 'desc')->paginate($porPagina);
    }

    /**
     * Obtiene un cliente por su id.
     */
    public static function obtenerPorId($id)
    {
        return DB::table('clientes')->where('id', $id)->first();
    }

    /**
     * Inserta un nuevo cliente en la base de datos.
     */
    public static function crear($data)
    {
        return DB::table('clientes')->insertGetId([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'cedula' => $data['cedula'],
            'telefono' => $data['telefono'],
            'direccion' => $data['direccion'],
            'email' => $data['email'],
            'status' => $data['status'] ?? 'activo',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Actualiza un cliente existente por su id.
     */
    public static function actualizar($id, $data)
    {
        return DB::table('clientes')->where('id', $id)->update([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'cedula' => $data['cedula'],
            'telefono' => $data['telefono'],
            'direccion' => $data['direccion'],
            'email' => $data['email'],
            'status' => $data['status'] ?? 'activo',
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Elimina un cliente por su id.
     */
    public static function eliminar($id)
    {
        return DB::table('clientes')->where('id', $id)->delete();
    }
}
