<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utensilio;
use App\Models\Inventario;

class UtensilioController extends Controller
{
    public function index()
    {
        $datosUtensilio = Utensilio::all();
        return view('Utensilio.index')->with('utensilios', $datosUtensilio);
    }

    public function create()
    {
        return view('Utensilio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'categoria' => 'required|max:255',
            'descripcion' => 'nullable|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $inventarioNuevo = new Inventario();
        $inventarioNuevo->fecha_entrada = date('Y-m-d');
        $inventarioNuevo->stock = $request->get('stock');
        $inventarioNuevo->save();

        $utensilioNuevo = new Utensilio();
        $utensilioNuevo->inventario_id = $inventarioNuevo->id;
        $utensilioNuevo->nombre = $request->get('nombre');
        $utensilioNuevo->categoria = $request->get('categoria');
        $utensilioNuevo->descripcion = $request->get('descripcion');
        $utensilioNuevo->save();
        $volver = $request->get('volver', '/utensilios');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/utensilios';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verUtensilio = Utensilio::findOrFail($id);
        return view('Utensilio.details')->with('ver', $verUtensilio);
    }

    public function edit(string $id)
    {
        $datoUtensilio = Utensilio::findOrFail($id);
        return view('Utensilio.edit')->with('dato', $datoUtensilio);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'categoria' => 'required|max:255',
            'descripcion' => 'nullable|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $utensilioActualizar = Utensilio::findOrFail($id);
        $utensilioActualizar->nombre = $request->get('nombre');
        $utensilioActualizar->categoria = $request->get('categoria');
        $utensilioActualizar->descripcion = $request->get('descripcion');
        $utensilioActualizar->save();
        $inventarioActualizar = Inventario::findOrFail($utensilioActualizar->inventario_id);
        $inventarioActualizar->stock = $request->get('stock');
        $inventarioActualizar->save();
        return redirect('/utensilios')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarUtensilio = Utensilio::findOrFail($id);
        return view('Utensilio.eliminar')->with('eliminado', $eliminarUtensilio);
    }

    public function destroy(string $id)
    {
        $eliminar = Utensilio::findOrFail($id);
        $inventario = $eliminar->inventario;
        $eliminar->delete();
        $inventario->delete();
        return redirect('/utensilios')->with('exito', 'Registro eliminado correctamente.');
    }
}
