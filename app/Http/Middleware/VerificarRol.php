<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    /**
     * Deja pasar solo a los usuarios cuyo rol esté en la lista.
     * Uso en rutas: ->middleware('rol:admin') o ->middleware('rol:admin,coordinador')
     * Si el usuario no tiene el rol, responde 403 (no basta con ocultar el enlace).
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->tieneRol(...$roles)) {
            abort(403, 'No tienes permiso para entrar a esta sección.');
        }

        return $next($request);
    }
}
