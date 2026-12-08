<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistroFamilia;

class RegistroFamiliaController extends Controller
{
    public function index()
    {
        $datosRegistroFamilia = RegistroFamilia::all();
        return view('RegistroFamilia.index')->with('familias', $datosRegistroFamilia);
    }

    public function create()
    {
        return view('RegistroFamilia.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'apellido' => 'required|max:255',
            'fecha_registro' => 'required|date',
        ]);

        $familiaNuevo = new RegistroFamilia();
        $familiaNuevo->apellido = $request->get('apellido');
        $familiaNuevo->fecha_registro = $request->get('fecha_registro');
        $familiaNuevo->asistente_id = session('usuario_id');
        $familiaNuevo->save();
        $volver = $request->get('volver', '/familias');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/familias';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verRegistroFamilia = RegistroFamilia::findOrFail($id);
        return view('RegistroFamilia.details')->with('ver', $verRegistroFamilia);
    }

    public function edit(string $id)
    {
        $datoRegistroFamilia = RegistroFamilia::findOrFail($id);
        return view('RegistroFamilia.edit')->with('dato', $datoRegistroFamilia);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'apellido' => 'required|max:255',
            'fecha_registro' => 'required|date',
        ]);

        $familiaActualizar = RegistroFamilia::findOrFail($id);
        $familiaActualizar->apellido = $request->get('apellido');
        $familiaActualizar->fecha_registro = $request->get('fecha_registro');
        $familiaActualizar->save();
        return redirect('/familias')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarRegistroFamilia = RegistroFamilia::findOrFail($id);
        return view('RegistroFamilia.eliminar')->with('eliminado', $eliminarRegistroFamilia);
    }

    public function destroy(string $id)
    {
        $eliminar = RegistroFamilia::findOrFail($id);
        $eliminar->delete();
        return redirect('/familias')->with('exito', 'Registro eliminado correctamente.');
    }
}
