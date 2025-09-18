<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_user')->only(['index', 'show']);
        $this->middleware('permission:create_user')->only(['create', 'store']);
        $this->middleware('permission:edit_user')->only(['edit', 'update']);
        $this->middleware('permission:delete_user')->only(['destroy']);
    }

    public function index()
    {
        $users = User::with('role')->get();
        return view('users.index', compact('users'));
    }


    public function create()
    {
        $roles = Role::all();          // para el select de un solo rol
        $permissions = Permission::all(); // para checkboxes opcionales
        return view('users.create', compact('roles', 'permissions'));
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role_id' => $validated['role_id'], // asignar rol directamente
        ]);

        if (!empty($validated['permissions'])) {
            $user->permissions()->sync($validated['permissions']); // permisos opcionales
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario creado con éxito.');
    }

    // Mostrar formulario de edición
    public function edit(User $user)
    {
        $roles = Role::all();           // Para el select de roles
        $permissions = Permission::all(); // Para checkboxes de permisos opcionales
        return view('users.edit', compact('user', 'roles', 'permissions'));
    }

    // Actualizar usuario
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'status' => $validated['status'],
        ]);

        // Sincronizar permisos opcionales
        if (!empty($validated['permissions'])) {
            $user->permissions()->sync($validated['permissions']);
        } else {
            $user->permissions()->detach();
        }

        return redirect()->route('users.index')->with('success', 'Usuario actualizado con éxito.');
    }

    // Eliminar usuario
    public function destroy(User $user)
    {
        $user->update(['status' => 'inactive']); // Desactiva el usuario en lugar de borrarlo

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario desactivado exitosamente.');
    }
}
