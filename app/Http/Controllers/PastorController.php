<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pastor;
use App\Support\Usuarios;
use Illuminate\Support\Facades\Hash;

class PastorController extends Controller
{
    public function index()
    {
        $datosPastor = Pastor::all();
        return view('Pastor.index')->with('pastores', $datosPastor);
    }

    public function create()
    {
        return view('Pastor.create');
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

        $pastorNuevo = new Pastor();
        $pastorNuevo->nombre = $request->get('nombre');
        $pastorNuevo->apellido = $request->get('apellido');
        $pastorNuevo->telefono = $request->get('telefono');
        $pastorNuevo->contrasena = Hash::make($request->get('contrasena'));
        $pastorNuevo->save();
        $volver = $request->get('volver', '/pastores');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/pastores';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verPastor = Pastor::findOrFail($id);
        return view('Pastor.details')->with('ver', $verPastor);
    }

    public function edit(string $id)
    {
        $datoPastor = Pastor::findOrFail($id);
        return view('Pastor.edit')->with('dato', $datoPastor);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'telefono' => 'nullable|max:255',
            'contrasena' => 'nullable|min:4|max:100',
        ]);
        if (Usuarios::nombreOcupado($request->get('nombre'), 'pastor', $id)) {
            return back()->withErrors(['nombre' => 'Ya existe un usuario con ese nombre.'])->withInput();
        }

        $pastorActualizar = Pastor::findOrFail($id);
        $pastorActualizar->nombre = $request->get('nombre');
        $pastorActualizar->apellido = $request->get('apellido');
        $pastorActualizar->telefono = $request->get('telefono');
        if ($request->get('contrasena')) {
            $pastorActualizar->contrasena = Hash::make($request->get('contrasena'));
        }
        $pastorActualizar->save();
        return redirect('/pastores')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarPastor = Pastor::findOrFail($id);
        return view('Pastor.eliminar')->with('eliminado', $eliminarPastor);
    }

    public function destroy(string $id)
    {
        $eliminar = Pastor::findOrFail($id);
        if ($eliminar->id == session('usuario_id')) {
            return redirect('/pastores')->withErrors('No puede eliminar el usuario con el que inició sesión.');
        }
        if ($eliminar->tesoreros()->count() > 0 || $eliminar->asistentes()->count() > 0) {
            return redirect('/pastores')->withErrors('Primero elimine los tesoreros y asistentes de este pastor.');
        }
        $eliminar->delete();
        return redirect('/pastores')->with('exito', 'Registro eliminado correctamente.');
    }
}
