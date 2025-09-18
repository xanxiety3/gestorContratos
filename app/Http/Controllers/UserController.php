<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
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
        $this->middleware('permission:edit_users')->only(['edit', 'update']);
        $this->middleware('permission:delete_users')->only(['destroy']);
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

        return view('welcome')->with('success', 'Usuario creado con éxito.');
    }
}
