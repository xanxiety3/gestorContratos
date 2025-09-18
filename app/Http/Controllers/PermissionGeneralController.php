<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;


class PermissionGeneralController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_permissions')->only(['index', 'show']);
        $this->middleware('permission:create_permissions')->only(['create', 'store']);
        $this->middleware('permission:edit_permissions')->only(['edit', 'update']);
        $this->middleware('permission:delete_permissions')->only(['destroy']);
    }

    //Mostrar todos los permisos
    public function index()
    {
        $permissions = Permission::paginate(10); // paginación
        return view('permissions.index', compact('permissions'));
    }

    //Mostrar formulario de creación
    public function create()
    {
        return view('permissions.create');
    }

    //Guardar nuevo permiso
    public function store(StorePermissionRequest $request)
    {
        Permission::create($request->validated());

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    //Mostrar detalles de un permiso
    public function show(Permission $permission)
    {
        return view('permissions.show', compact('permission'));
    }


    //Mostrar formulario de edición
    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }


    //Actualizar permiso
    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        $permission->update($request->validated());

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    //Desactivar permiso (soft delete)
    public function destroy(Permission $permission)
    {
        $permission->update(['status' => 'inactive']);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission deactivated successfully.');
    }
}
