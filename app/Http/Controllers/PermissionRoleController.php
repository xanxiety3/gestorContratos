<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class PermissionRoleController extends Controller
{
public function __construct()
    {
        // Middleware de permisos
        $this->middleware('permission:assign_permissions_to_role')->only(['create', 'store', 'edit', 'update']);
    }

    // Mostrar formulario para asignar permisos extra a un usuario
    public function create()
    {
        $role = Role::where('status', 'active')->get();
        $permissions = Permission::where('status', 'active')->get();

        return view('Roles.assign_permissions_create', compact('role', 'permissions'));
    }

    // Guardar los permisos asignados al usuario
    public function store(Request $request)
    {
        $request->validate([
            'rol_id' => 'required|exists:roles,id',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $rol = Role::findOrFail($request->rol_id);

        // Asignar permisos adicionales
        $rol->permissions()->sync($request->permissions ?? []);

        return redirect()->route('role.index')
            ->with('success', 'Permisos asignados correctamente al usuario ' . $rol->name);
    }

    // Editar permisos de un usuario existente
    public function edit(Role $rol)
    {
        $permissions = Permission::where('status', 'active')->get();

        return view('role.assign_permissions_edit', compact('rol', 'permissions'));
    }

    // Actualizar permisos de un usuario
    public function update(Request $request, Role $rol)
    {
        $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $rol->permissions()->sync($request->permissions ?? []);

        return redirect()->route('role.index')
            ->with('success', 'Permisos actualizados correctamente para el usuario ' . $rol->name);
    }
}
