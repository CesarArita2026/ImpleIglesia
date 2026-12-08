<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarRol
{
    // Uso en las rutas: ->middleware('rol:pastor') o ->middleware('rol:pastor,asistente')
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $rol = session('rol');

        if (! $rol) {
            return redirect()->route('login');
        }

        if (! in_array($rol, $roles)) {
            return redirect()->route($rol)->withErrors('No tiene permiso para entrar a esa sección.');
        }

        return $next($request);
    }
}
