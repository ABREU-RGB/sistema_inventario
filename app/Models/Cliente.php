<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
     * Busca clientes paginados por coincidencia en nombre, apellido, cédula, email o teléfono.
     */
    public static function buscarClientes($buscar = null, $porPagina = 10)
    {
        $query = DB::table('clientes')
            ->select(
                'clientes.id',
                'clientes.nombre',
                'clientes.apellido',
                'clientes.cedula',
                'clientes.telefono',
                'clientes.direccion',
                'clientes.email',
                'clientes.status',
                'clientes.created_at',
                'clientes.updated_at'
            )
            ->where('clientes.status', '<>', '0');

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('clientes.nombre', 'like', "%{$buscar}%")
                  ->orWhere('clientes.apellido', 'like', "%{$buscar}%")
                  ->orWhere('clientes.cedula', 'like', "%{$buscar}%")
                  ->orWhere('clientes.telefono', 'like', "%{$buscar}%")
                  ->orWhere('clientes.email', 'like', "%{$buscar}%");
            });
        }

        return $query->orderBy('clientes.id', 'desc')->paginate($porPagina);
    }

    /**
     * Obtiene un cliente por su id.
     */
    public static function obtenerPorId($id)
    {
        return DB::table('clientes')
            ->select(
                'clientes.id',
                'clientes.nombre',
                'clientes.apellido',
                'clientes.cedula',
                'clientes.telefono',
                'clientes.direccion',
                'clientes.email',
                'clientes.status',
                'clientes.created_at',
                'clientes.updated_at'
            )
            ->where('id', $id)
            ->first();
    }

    /**
     * Inserta un nuevo cliente (como usuario con perfil cliente) en la base de datos.
     */
    public static function crear($data)
    {
        return DB::table('clientes')->insertGetId([
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'cedula' => $data['cedula'],
            'telefono' => $data['telefono'],
            'direccion' => $data['direccion'] ?? '',
            'email' => $data['email'] ?? '',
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
            'direccion' => $data['direccion'] ?? '',
            'email' => $data['email'] ?? '',
            'status' => $data['status'] ?? 'activo',
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Elimina un cliente por su id (eliminado lógico, queda en 0).
     */
    public static function eliminar($id)
    {
        return DB::table('clientes')->where('id', $id)->update([
            'status' => '0',
            'updated_at' => Carbon::now()
        ]);
    }
}
