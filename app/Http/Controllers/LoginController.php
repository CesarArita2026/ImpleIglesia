<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use App\Models\Pastor;
use App\Models\Tesorero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function mostrar()
    {
        // Si ya inició sesión, lo mandamos a su panel
        if (session('rol')) {
            return redirect()->route(session('rol'));
        }

        return view('auth.login');
    }

    public function entrar(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'password' => 'required',
        ]);

        // Buscamos el nombre primero entre pastores, luego tesoreros y luego asistentes
        $usuario = null;
        $rol = null;

        $pastor = Pastor::where('nombre', $request->nombre)->first();
        $tesorero = Tesorero::where('nombre', $request->nombre)->first();
        $asistente = Asistente::where('nombre', $request->nombre)->first();

        if ($pastor) {
            $usuario = $pastor;
            $rol = 'pastor';
        } elseif ($tesorero) {
            $usuario = $tesorero;
            $rol = 'tesorero';
        } elseif ($asistente) {
            $usuario = $asistente;
            $rol = 'asistente';
        }

        if (! $usuario || ! Hash::check($request->password, $usuario->contrasena)) {
            return back()
                ->withErrors(['nombre' => 'Nombre o contraseña incorrectos.'])
                ->withInput($request->only('nombre'));
        }

        $request->session()->regenerate();

        session([
            'rol' => $rol,
            'usuario_id' => $usuario->id,
            'usuario_nombre' => $usuario->nombre . ' ' . $usuario->apellido,
        ]);

        return redirect()->route($rol);
    }

    public function salir(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function cambiarContrasena(Request $request)
    {
        $request->validate([
            'contrasena_actual' => 'required',
            'contrasena_nueva' => 'required|min:4|confirmed',
        ]);

        $modelos = [
            'pastor' => Pastor::class,
            'tesorero' => Tesorero::class,
            'asistente' => Asistente::class,
        ];

        $clase = $modelos[session('rol')];
        $usuario = $clase::find(session('usuario_id'));

        if (! Hash::check($request->contrasena_actual, $usuario->contrasena)) {
            return back()->withErrors(['contrasena_actual' => 'La contraseña actual no es correcta.']);
        }

        $usuario->update(['contrasena' => Hash::make($request->contrasena_nueva)]);

        return back()->with('exito', 'Contraseña cambiada correctamente.');
    }
}
