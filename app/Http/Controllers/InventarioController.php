<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;

class InventarioController extends Controller
{
    public function index()
    {
        $datosInventario = Inventario::all();
        return view('Inventario.index')->with('inventarios', $datosInventario);
    }

    public function create()
    {
        return view('Inventario.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha_entrada' => 'required|date',
            'stock' => 'required|integer|min:0',
        ]);

        $inventarioNuevo = new Inventario();
        $inventarioNuevo->fecha_entrada = $request->get('fecha_entrada');
        $inventarioNuevo->stock = $request->get('stock');
        $inventarioNuevo->save();
        $volver = $request->get('volver', '/inventarios');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/inventarios';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verInventario = Inventario::findOrFail($id);
        return view('Inventario.details')->with('ver', $verInventario);
    }

    public function edit(string $id)
    {
        $datoInventario = Inventario::findOrFail($id);
        return view('Inventario.edit')->with('dato', $datoInventario);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'fecha_entrada' => 'required|date',
            'stock' => 'required|integer|min:0',
        ]);

        $inventarioActualizar = Inventario::findOrFail($id);
        $inventarioActualizar->fecha_entrada = $request->get('fecha_entrada');
        $inventarioActualizar->stock = $request->get('stock');
        $inventarioActualizar->save();
        return redirect('/inventarios')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarInventario = Inventario::findOrFail($id);
        return view('Inventario.eliminar')->with('eliminado', $eliminarInventario);
    }

    public function destroy(string $id)
    {
        $eliminar = Inventario::findOrFail($id);
        $eliminar->delete();
        return redirect('/inventarios')->with('exito', 'Registro eliminado correctamente.');
    }

    public function sumar(string $id)
    {
        $inventario = Inventario::findOrFail($id);
        $inventario->increment('stock');
        return back()->with('exito', 'Se sumó 1 al stock.');
    }
}
