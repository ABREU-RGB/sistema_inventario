<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Renderiza la lista paginada de usuarios en el sistema.
     */
    public function index()
    {
        $perPage = request()->get('perPage', 10);
        $buscar = request()->get('buscar');
        $usuarios = User::buscarUsuarios($buscar, $perPage);
        return view('usuarios.index', compact('usuarios', 'perPage', 'buscar'));
    }

    /**
     * Visualiza los datos de perfil.
     */
    public function show($id)
    {
        $usuario = User::obtenerPorId($id);
        return view('usuarios.perfil', compact('usuario'));
    }

    /**
     * Realiza el registro del usuario (Ahora con Query Builder en vez de Eloquent).
     */
    public function store(Request $request)
    {
        // Validaciones regulares
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'email' => 'required|string|email|unique:users,email',
            'perfil' => 'required|string|in:administrador,estudiante,bibliotecario,cliente',
            'password' => 'required|string|min:6|confirmed',
            'cedula' => 'nullable|string|max:255|unique:users,cedula',
            'telefono' => 'nullable|string|max:255',
            'direccion' => 'nullable|string',
            'status' => 'nullable|string|in:activo,inactivo',
        ]);

        $userId = User::crearUsuario($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'El usuario se creó correctamente.',
                'data' => [
                    'id' => $userId,
                    'perfil' => $validated['perfil'],
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]
            ]);
        }

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }



    /**
     * Trae el formulario cargado con información para edición.
     */
    public function edit($id)
    {
        $usuarios = User::obtenerPorId($id);
        return view('usuarios.edit', compact('usuarios'));
    }

    /**
     * Actualiza los datos generales (sin tocar contraseñas)
     */
    public function update(Request $request, $id)
    {
        // Validar los datos del formulario
        $validated = $request->validate([
            'perfil' => 'required|string|in:administrador,estudiante,bibliotecario,cliente',
            'name' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $id,
            'cedula' => 'nullable|string|max:255|unique:users,cedula,' . $id,
            'telefono' => 'nullable|string|max:255',
            'direccion' => 'nullable|string',
            'status' => 'nullable|string|in:activo,inactivo',
        ]);

        User::actualizarUsuario($id, $validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'El usuario se actualizó correctamente.',
            ]);
        }

        return redirect()->route('usuarios.index')->with('success', 'usuario actualizado correctamente.');
    }

    /**
     * Lógica para reinicio y encriptado manual de nuevas contraseñas.
     */
    public function updatePassword(Request $request, $id)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Usar tu método estático que ya existe
        $user = User::obtenerPorIdContraseña($id);
        
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado.',
                ], 404);
            }
            return redirect()->route('usuarios.index')->with('error', 'Usuario no encontrado.');
        }

        // Verificar que la contraseña actual sea correcta
        if (!Hash::check($validated['current_password'], $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'La contraseña actual no es correcta.',
                ], 422);
            }
            return redirect()->back()->withErrors(['current_password' => 'La contraseña actual no es correcta.']);
        }

        // Actualizar la contraseña
        User::actualizarContraseñaUsuario($id, $validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contraseña actualizada correctamente.',
            ]);
        }

        return redirect()->route('usuarios.index')->with('success', 'Contraseña actualizada correctamente.');
}

}