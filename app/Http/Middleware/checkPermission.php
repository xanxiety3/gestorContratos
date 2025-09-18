<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Maneja la validación de permisos en rutas/controladores.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $permission  (nombre del permiso requerido)
     * @return mixed
     */
    public function handle($request, Closure $next, $permission)
    {
        $user = Auth::user();
        

        // Si no hay usuario autenticado
        if (!$user) {
            abort(403, 'Acceso denegado: no autenticado.');
        }

        // Verificar permisos directos del usuario
        $hasDirectPermission = $user->permissions()->where('name', $permission)->exists();

        // Verificar permisos por rol
        $hasRolePermission = $user->role
            && $user->role->permissions()->where('name', $permission)->exists();

        // Si no tiene el permiso ni por usuario ni por rol → denegar
        if (! $hasDirectPermission && ! $hasRolePermission) {
            abort(403, 'Acceso denegado: no tienes el permiso "' . $permission . '".');
        }

        return $next($request);
    }
}
