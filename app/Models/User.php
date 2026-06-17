<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'perfil',
        'name',
        'email',
        'password',
    ];

    /**
     * Filtra perfiles, nombres y correos empleando DB::table.
     * 
     * @param string|null $buscar   Texto a localizar.
     * @param int         $cantidad Cantidad de resultados.
     */
    public static function buscarUsuarios($buscar = null, $cantidad = 10)
{
    $query = DB::table('users');

        // Se agrupa en OR para buscar en múltiples campos
    if ($buscar) {
        
            $query->where(function ($q) use ($buscar) {
                $q->where('perfil', 'like', "%{$buscar}%")
                  ->orWhere('name', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%");
            });

    }

    return $query->paginate($cantidad);
}

    /**
     * Retorna paginación simple de todos los usuarios
     */
    public static function obtenerTodos($cantidad = 10)
    {
        return DB::table('users')->paginate($cantidad);
    }

    /**
     * Rescata el registro de un solo usuario.
     */
    public static function obtenerPorId($id)
    {
        return DB::table('users')->where('id', $id)->first();
    }

    /**
     * Creación de usuario directamente desde Query Builder
     * 
     * @param array $data Los datos ya validados por el controlador
     */
    public static function crearUsuario($data)
    {
        // insertGetId asegura insertar la fila y devolver al mismo tiempo su PK
        return DB::table('users')->insertGetId([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'perfil'     => $data['perfil'],
            // En Query Builder no hay autohashing (Cast), por ende se encripta manualmente
            'password'   => Hash::make($data['password']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Modifica perfil usando builder.
     */
    public static function actualizarUsuario($id, $data)
    {
        return DB::table('users')->where('id', $id)->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'perfil' => $data['perfil'] ?? 'estudiante',
            'updated_at' => Carbon::now(),
        ]);
    }

    public static function obtenerPorIdContraseña($id)
    {
        return DB::table('users')->where('id', $id)->first();
    }

    /**
     * Sobrescribe el cifrado del usuario al actualizar contraseñas.
     */
    public static function actualizarContraseñaUsuario($id, $data)
    {
        return DB::table('users')->where('id', $id)->update([
            // 'password' => $data['password'],
            'password' => Hash::make($data['password']),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
