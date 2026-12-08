<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lider;

class LiderController extends Controller
{
    public function index()
    {
        $datosLider = Lider::all();
        return view('Lider.index')->with('lideres', $datosLider);
    }

    public function create()
    {
        return view('Lider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'telefono' => 'nullable|max:255',
        ]);

        $liderNuevo = new Lider();
        $liderNuevo->nombre = $request->get('nombre');
        $liderNuevo->apellido = $request->get('apellido');
        $liderNuevo->telefono = $request->get('telefono');
        $liderNuevo->save();
        $volver = $request->get('volver', '/lideres');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/lideres';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verLider = Lider::findOrFail($id);
        return view('Lider.details')->with('ver', $verLider);
    }

    public function edit(string $id)
    {
        $datoLider = Lider::findOrFail($id);
        return view('Lider.edit')->with('dato', $datoLider);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'apellido' => 'required|max:255',
            'telefono' => 'nullable|max:255',
        ]);

        $liderActualizar = Lider::findOrFail($id);
        $liderActualizar->nombre = $request->get('nombre');
        $liderActualizar->apellido = $request->get('apellido');
        $liderActualizar->telefono = $request->get('telefono');
        $liderActualizar->save();
        return redirect('/lideres')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarLider = Lider::findOrFail($id);
        return view('Lider.eliminar')->with('eliminado', $eliminarLider);
    }

    public function destroy(string $id)
    {
        $eliminar = Lider::findOrFail($id);
        $eliminar->delete();
        return redirect('/lideres')->with('exito', 'Registro eliminado correctamente.');
    }
}
