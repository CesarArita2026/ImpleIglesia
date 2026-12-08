<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asistente;
use App\Support\Usuarios;
use Illuminate\Support\Facades\Hash;

class AsistenteController extends Controller
{
    public function index()
    {
        $datosAsistente = Asistente::all();
        return view('Asistente.index')->with('asistentes', $datosAsistente);
    }

    public function create()
    {
        return view('Asistente.create');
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

        $asistenteNuevo = new Asistente();
        $asistenteNuevo->nombre = $request->get('nombre');
        $asistenteNuevo->apellido = $request->get('apellido');
        $asistenteNuevo->telefono = $request->get('telefono');
        $asistenteNuevo->contrasena = Hash::make($request->get('contrasena'));
        $asistenteNuevo->pastor_id = session('usuario_id');
        $asistenteNuevo->save();
        $volver = $request->get('volver', '/asistentes');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/asistentes';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verAsistente = Asistente::findOrFail($id);
        return view('Asistente.details')->with('ver', $verAsistente);
    }

    public function edit(string $id)
    {
        $datoAsistente = Asistente::findOrFail($id);
        return view('Asistente.edit')->with('dato', $datoAsistente);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'telefono' => 'nullable|max:255',
            'contrasena' => 'nullable|min:4|max:100',
        ]);
        if (Usuarios::nombreOcupado($request->get('nombre'), 'asistente', $id)) {
            return back()->withErrors(['nombre' => 'Ya existe un usuario con ese nombre.'])->withInput();
        }

        $asistenteActualizar = Asistente::findOrFail($id);
        $asistenteActualizar->nombre = $request->get('nombre');
        $asistenteActualizar->apellido = $request->get('apellido');
        $asistenteActualizar->telefono = $request->get('telefono');
        if ($request->get('contrasena')) {
            $asistenteActualizar->contrasena = Hash::make($request->get('contrasena'));
        }
        $asistenteActualizar->save();
        return redirect('/asistentes')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarAsistente = Asistente::findOrFail($id);
        return view('Asistente.eliminar')->with('eliminado', $eliminarAsistente);
    }

    public function destroy(string $id)
    {
        $eliminar = Asistente::findOrFail($id);
        $eliminar->delete();
        return redirect('/asistentes')->with('exito', 'Registro eliminado correctamente.');
    }
}
