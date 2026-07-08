<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $clientes = Cliente::buscarClientes($buscar, 10);

        if ($request->ajax()) {
            return view('clientes.components.indexContent', compact('clientes', 'buscar'));
        }
        return view('clientes.index', compact('clientes', 'buscar'));
    }

    public function create(Request $request)
    {
        if ($request->ajax()) {
            return view('clientes.components.createContent');
        }
        return redirect()->route('clientes.index');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['email'] = $request->input('email') ?: '';
        $data['direccion'] = $request->input('direccion') ?: '';
        $data['status'] = $request->input('status') ?: 'activo';

        $validator = Validator::make($data, [
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'cedula_tipo' => 'required|in:V,J,P',
            'cedula' => ['required', 'regex:/^[0-9]{1,9}$/'],
            'codigo_area' => ['nullable', 'regex:/^\+?\d{1,4}$/'],
            'telefono' => ['required', 'regex:/^[0-9]{1,13}$/'],
            'direccion' => 'nullable|string',
            'email' => 'nullable|string|email|max:255|unique:clientes,email',
            'status' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Construir cédula completa (tipo + dígitos)
        $cedulaFull = strtoupper($request->input('cedula_tipo')) . preg_replace('/\D/', '', $request->input('cedula'));

        // Verificar unicidad de la cédula completa
        $exists = DB::table('clientes')->where('cedula', $cedulaFull)->exists();
        if ($exists) {
            return back()->withErrors(['cedula' => 'La cédula ya está registrada.'])->withInput();
        }

        // Unir código de área y teléfono en solo dígitos
        $codigoArea = $request->input('codigo_area', '');
        $telefonoDigits = preg_replace('/\D/', '', $codigoArea . $request->input('telefono'));

        try {
            $data['email'] = $request->input('email') ?: '';
            $data['direccion'] = $request->input('direccion') ?: '';
            $data['cedula'] = $cedulaFull;
            $data['telefono'] = $telefonoDigits;
            Cliente::crear($data);

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Cliente creado correctamente.'
                ], 200);
            }

            return redirect()
                ->route('clientes.index')
                ->with('success', 'Cliente creado correctamente.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al crear el cliente. ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error al crear el cliente.'])
                ->withInput();
        }
    }

    public function edit($id)
    {
        $cliente = Cliente::obtenerPorId($id);
        if (!$cliente) {
            abort(404, 'Cliente no encontrado');
        }

        if (request()->ajax()) {
            return view('clientes.components.editContent', compact('cliente', 'id'));
        }
        return view('clientes.edit', compact('cliente', 'id'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $data['email'] = $request->input('email') ?: '';
        $data['direccion'] = $request->input('direccion') ?: '';
        $data['status'] = $request->input('status') ?: 'activo';

        $validator = Validator::make($data, [
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'cedula_tipo' => 'required|in:V,J,P',
            'cedula' => ['required', 'regex:/^[0-9]{1,9}$/'],
            'codigo_area' => ['nullable', 'regex:/^\+?\d{1,4}$/'],
            'telefono' => ['required', 'regex:/^[0-9]{1,13}$/'],
            'direccion' => 'nullable|string',
            'email' => 'nullable|string|email|max:255|unique:clientes,email,' . $id,
            'status' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Construir cédula completa (tipo + dígitos)
        $cedulaFull = strtoupper($request->input('cedula_tipo')) . preg_replace('/\D/', '', $request->input('cedula'));

        // Verificar unicidad de la cédula completa (excluyendo el registro actual)
        $exists = DB::table('clientes')->where('cedula', $cedulaFull)->where('id', '<>', $id)->exists();
        if ($exists) {
            return back()->withErrors(['cedula' => 'La cédula ya está registrada por otro cliente.'])->withInput();
        }

        // Unir código de área y teléfono en solo dígitos
        $codigoArea = $request->input('codigo_area', '');
        $telefonoDigits = preg_replace('/\D/', '', $codigoArea . $request->input('telefono'));

        try {
            $data['email'] = $request->input('email') ?: '';
            $data['direccion'] = $request->input('direccion') ?: '';
            $data['cedula'] = $cedulaFull;
            $data['telefono'] = $telefonoDigits;
            Cliente::actualizar($id, $data);

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Cliente actualizado correctamente.'
                ], 200);
            }

            return redirect()
                ->route('clientes.index')
                ->with('success', 'Cliente actualizado correctamente.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error al actualizar el cliente. ' . $e->getMessage()
                ], 500);
            }

            return back()
                ->withErrors(['general' => 'Error al actualizar el cliente.'])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            Cliente::eliminar($id);
            return redirect()
                ->route('clientes.index')
                ->with('success', 'Cliente eliminado correctamente.');
        } catch (Exception $e) {
            return redirect()
                ->route('clientes.index')
                ->with('error', 'Error al eliminar el cliente: ' . $e->getMessage());
        }
    }
}
