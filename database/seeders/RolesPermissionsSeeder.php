<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // -----------------------------
        // 1️⃣ Crear permisos básicos
        // -----------------------------
        $permissions = [
            // Usuarios
            ['name' => 'create_user', 'description' => 'Crear usuarios', 'status' => 'active'],
            ['name' => 'view_user', 'description' => 'Ver usuarios', 'status' => 'active'],
            ['name' => 'edit_user', 'description' => 'Editar usuarios', 'status' => 'active'],
            ['name' => 'delete_user', 'description' => 'Eliminar usuarios', 'status' => 'active'],

            // Contratos
            ['name' => 'create_contract', 'description' => 'Crear contratos', 'status' => 'active'],
            ['name' => 'view_contract', 'description' => 'Ver contratos', 'status' => 'active'],
            ['name' => 'edit_contract', 'description' => 'Editar contratos', 'status' => 'active'],
            ['name' => 'delete_contract', 'description' => 'Eliminar contratos', 'status' => 'active'],

            // Roles
            ['name' => 'create_roles', 'description' => 'Crear roles', 'status' => 'active'],
            ['name' => 'view_roles', 'description' => 'Ver roles', 'status' => 'active'],
            ['name' => 'edit_roles', 'description' => 'Editar roles', 'status' => 'active'],
            ['name' => 'delete_roles', 'description' => 'Eliminar roles', 'status' => 'active'],

            // Permisos
            ['name' => 'create_permissions', 'description' => 'Crear permisos', 'status' => 'active'],
            ['name' => 'view_permissions', 'description' => 'Ver permisos', 'status' => 'active'],
            ['name' => 'edit_permissions', 'description' => 'Editar permisos', 'status' => 'active'],
            ['name' => 'delete_permissions', 'description' => 'Eliminar permisos', 'status' => 'active'],
            
            // Asignaciones
            ['name' => 'assign_permissions_to_role', 'description' => 'Asignar permisos a roles', 'status' => 'active'],
            ['name' => 'assign_permissions_to_user', 'description' => 'Asignar permisos a usuarios', 'status' => 'active'],
        ];


        foreach ($permissions as $perm) {
            Permission::updateOrCreate(['name' => $perm['name']], $perm);
        }

        // -----------------------------
        // 2️⃣ Crear roles
        // -----------------------------
        $roles = [
            ['name' => 'Administrador', 'description' => 'Administrador total', 'status' => 'active'],
            ['name' => 'Supervisor', 'description' => 'Supervisor de contratos creados', 'status' => 'active'],
            ['name' => 'Contratador', 'description' => 'Usuario final creador de contratos', 'status' => 'active'],
        ];

        $adminRole = null;

        foreach ($roles as $roleData) {
            $role = Role::updateOrCreate(['name' => $roleData['name']], $roleData);

            // Guardar referencia del rol admin
            if ($role->name === 'Administrador') {
                $adminRole = $role;
                $role->permissions()->sync(Permission::pluck('id')->toArray());
            }

            if ($role->name === 'Supervisor') {
                $rolePerms = Permission::whereIn('name', ['create_contract', 'view_contract'])->pluck('id')->toArray();
                $role->permissions()->sync($rolePerms);
            }
        }

        // Cliente no tiene permisos por defecto

        // Crear usuario admin y asignar rol
        if ($adminRole) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Leidi',
                    'password' => bcrypt('12345678'),
                    'role_id' => $adminRole->id, // ahora sí existe
                ]
            );

            // Opcional: permisos directos vacíos
            $admin->permissions()->sync([]);
        }

        echo "Seeder ejecutado: Roles, Permisos.\n";
    }
}
