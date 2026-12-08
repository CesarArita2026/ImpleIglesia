<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tesorero;
use App\Support\Usuarios;
use Illuminate\Support\Facades\Hash;

class TesoreroController extends Controller
{
    public function index()
    {
        $datosTesorero = Tesorero::all();
        return view('Tesorero.index')->with('tesoreros', $datosTesorero);
    }

    public function create()
    {
        return view('Tesorero.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'telefono' => 'nullable|max:255',
            'contrasena' => 'required|min:4|max:100',
        ]);
        if (Usuarios::nombreOcupado($request->get('nombre'))) {
            return back()->withErrors(['nombre' => 'Ya existe un usuario con ese nombre.'])->withInput();
        }

        $tesoreroNuevo = new Tesorero();
        $tesoreroNuevo->nombre = $request->get('nombre');
        $tesoreroNuevo->apellido = $request->get('apellido');
        $tesoreroNuevo->telefono = $request->get('telefono');
        $tesoreroNuevo->contrasena = Hash::make($request->get('contrasena'));
        $tesoreroNuevo->pastor_id = session('usuario_id');
        $tesoreroNuevo->save();
        $volver = $request->get('volver', '/tesoreros');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/tesoreros';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verTesorero = Tesorero::findOrFail($id);
        return view('Tesorero.details')->with('ver', $verTesorero);
    }

    public function edit(string $id)
    {
        $datoTesorero = Tesorero::findOrFail($id);
        return view('Tesorero.edit')->with('dato', $datoTesorero);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'telefono' => 'nullable|max:255',
            'contrasena' => 'nullable|min:4|max:100',
        ]);
        if (Usuarios::nombreOcupado($request->get('nombre'), 'tesorero', $id)) {
            return back()->withErrors(['nombre' => 'Ya existe un usuario con ese nombre.'])->withInput();
        }

        $tesoreroActualizar = Tesorero::findOrFail($id);
        $tesoreroActualizar->nombre = $request->get('nombre');
        $tesoreroActualizar->apellido = $request->get('apellido');
        $tesoreroActualizar->telefono = $request->get('telefono');
        if ($request->get('contrasena')) {
            $tesoreroActualizar->contrasena = Hash::make($request->get('contrasena'));
        }
        $tesoreroActualizar->save();
        return redirect('/tesoreros')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarTesorero = Tesorero::findOrFail($id);
        return view('Tesorero.eliminar')->with('eliminado', $eliminarTesorero);
    }

    public function destroy(string $id)
    {
        $eliminar = Tesorero::findOrFail($id);
        $eliminar->delete();
        return redirect('/tesoreros')->with('exito', 'Registro eliminado correctamente.');
    }
}
