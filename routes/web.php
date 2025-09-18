<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionGeneralController;
use App\Http\Controllers\PermissionRoleController;
use App\Http\Controllers\PermissionUserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Rutas publicas
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Grupo de rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {

    // Ruta del dashboard
     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rutas de Roles con permisos
    Route::resource('roles', RoleController::class);

    // Rutas de Permisos con permisos
    Route::resource('permissions', PermissionGeneralController::class);

    //Rutas de usuarios
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');


    // Asignar permisos a usuarios
    Route::get('users/permissions/create', [PermissionUserController::class, 'create'])->name('users.permissions.create');
    Route::post('users/permissions', [PermissionUserController::class, 'store'])->name('users.permissions.store');
    Route::get('users/{user}/permissions/edit', [PermissionUserController::class, 'edit'])->name('users.permissions.edit');
    Route::put('users/{user}/permissions', [PermissionUserController::class, 'update'])->name('users.permissions.update');

    // Asignar permisos a un rol
    Route::get('roles/{role}/permissions/create', [PermissionRoleController::class, 'create'])->name('roles.permissions.create');
    Route::post('roles/{role}/permissions', [PermissionRoleController::class, 'store'])->name('roles.permissions.store');
    Route::get('roles/{role}/permissions/edit', [PermissionRoleController::class, 'edit'])->name('roles.permissions.edit');
    Route::put('roles/{role}/permissions', [PermissionRoleController::class, 'update'])->name('roles.permissions.update');
});
