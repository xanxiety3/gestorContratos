<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use App\Models\Role;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_roles')->only(['index', 'show']);
        $this->middleware('permission:create_roles')->only(['create', 'store']);
        $this->middleware('permission:edit_roles')->only(['edit', 'update']);
        $this->middleware('permission:delete_roles')->only(['destroy']);
    }

    // Mostrar listado de roles
    public function index()
    {
        $roles = Role::paginate(10); // Paginación de 10 en 10
        return view('roles.index', compact('roles'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('roles.create');
    }

    // Guardar un nuevo rol
    public function store(StoreRoleRequest $request)
    {
        Role::create($request->validated()); // Valida y guarda el rol

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol creado exitosamente.');
    }

    // Mostrar detalle de un rol
    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        // Traer el rol según el ID
        $role = Role::findOrFail($id);

        // Traer todos los permisos
        $permissions = Permission::all();

        // Pasar las variables a la vista
        return view('roles.edit', compact('role', 'permissions'));
    }


    // Actualizar un rol
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $role->update($request->validated()); // Actualiza con datos validados

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol actualizado exitosamente.');
    }

    // "Eliminar" rol → cambiar estado a inactivo
    public function destroy(Role $role)
    {
        $role->update(['status' => 'inactive']); // Desactiva el rol en lugar de borrarlo

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol desactivado exitosamente.');
    }
}
