<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Puesto;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        // Solo el administrador puede acceder a este módulo
        $this->middleware('role:Administrador');
    }

    /**
     * Mostrar listado de usuarios
     */
    public function index()
    {
        $usuarios = User::with('roles', 'puesto')->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar formulario para crear un nuevo usuario
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name');
        $puestos = Puesto::all();
        return view('usuarios.create', compact('roles', 'puestos'));
    }

    /**
     * Guardar un nuevo usuario
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|unique:users,email',
            'password'         => 'required|min:6',
            'role'             => 'required|string',
            'puesto_id'        => 'nullable|exists:puestos,id',
            'telefono'         => 'nullable|string|max:20',
            'numero_empleado'  => 'required|string|max:20|unique:users,numero_empleado',
        ], [
            'numero_empleado.required' => 'El número de empleado es obligatorio.',
            'numero_empleado.unique'   => '⚠️ El número de empleado ingresado ya existe. Por favor, elige otro.',
        ]);

        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->telefono = $request->telefono;
        $usuario->numero_empleado = $request->numero_empleado;
        $usuario->puesto_id = $request->puesto_id;
        $usuario->password = Hash::make($request->password);
        $usuario->save();

        $usuario->assignRole($request->role);

        return redirect()->route('usuarios.index')->with('success', '✅ Usuario creado correctamente.');
    }

    /**
     * Mostrar formulario de edición de usuario
     */
    public function edit(User $usuario)
    {
        $roles = Role::pluck('name', 'name');
        $puestos = Puesto::all();
        return view('usuarios.edit', compact('usuario', 'roles', 'puestos'));
    }

    /**
     * Actualizar un usuario existente
     */
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|unique:users,email,' . $usuario->id,
            'password'         => 'nullable|min:6',
            'role'             => 'required|string',
            'puesto_id'        => 'nullable|exists:puestos,id',
            'telefono'         => 'nullable|string|max:20',
            'numero_empleado'  => 'required|string|max:20|unique:users,numero_empleado,' . $usuario->id,
        ], [
            'numero_empleado.required' => 'El número de empleado es obligatorio.',
            'numero_empleado.unique'   => '⚠️ Ya existe otro empleado con este número. Por favor, usa uno diferente.',
        ]);

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->telefono = $request->telefono;
        $usuario->numero_empleado = $request->numero_empleado;
        $usuario->puesto_id = $request->puesto_id;

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();
        $usuario->syncRoles([$request->role]);

        return redirect()->route('usuarios.index')->with('success', '✅ Usuario actualizado correctamente.');
    }

    /**
     * Eliminar usuario
     */
    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', '🗑️ Usuario eliminado correctamente.');
    }

    /**
     * Mostrar formulario de asignación de puesto a un usuario específico
     */
    public function asignarPuesto(User $usuario)
    {
        $puestos = Puesto::all();
        return view('usuarios.asignar_puesto', compact('usuario', 'puestos'));
    }

    /**
     * Guardar asignación de puesto
     */
    public function asignarPuestoStore(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'puesto_id' => 'required|exists:puestos,id',
        ]);

        $usuario = User::findOrFail($request->user_id);
        $usuario->puesto_id = $request->puesto_id;
        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', '✅ Puesto asignado correctamente.');
    }
}
