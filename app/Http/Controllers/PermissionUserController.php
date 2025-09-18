<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionUserController extends Controller
{
    public function __construct()
    {
        // Middleware de permisos
        $this->middleware('permission:assign_permissions_to_users')->only(['create', 'store', 'edit', 'update']);
    }

    // Mostrar formulario para asignar permisos extra a un usuario
    public function create()
    {
        $users = User::where('status', 'active')->get();
        $permissions = Permission::where('status', 'active')->get();

        return view('users.assign_permissions_create', compact('users', 'permissions'));
    }

    // Guardar los permisos asignados al usuario
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user = User::findOrFail($request->user_id);

        // Asignar permisos adicionales
        $user->permissions()->sync($request->permissions ?? []);

        return redirect()->route('users.index')
            ->with('success', 'Permisos asignados correctamente al usuario ' . $user->name);
    }

    // Editar permisos de un usuario existente
    public function edit(User $user)
    {
        $permissions = Permission::where('status', 'active')->get();

        return view('users.assign_permissions_edit', compact('user', 'permissions'));
    }

    // Actualizar permisos de un usuario
    public function update(Request $request, User $user)
    {
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user->permissions()->sync($request->permissions ?? []);

        return redirect()->route('users.index')
            ->with('success', 'Permisos actualizados correctamente para el usuario ' . $user->name);
    }
}

