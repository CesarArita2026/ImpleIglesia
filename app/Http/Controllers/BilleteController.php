<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Billete;

class BilleteController extends Controller
{
    public function index()
    {
        $datosBillete = Billete::all();
        return view('Billete.index')->with('billetes', $datosBillete);
    }

    public function create()
    {
        return view('Billete.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'valor' => 'required|integer|min:1|unique:billetes,valor',
        ]);

        $billeteNuevo = new Billete();
        $billeteNuevo->valor = $request->get('valor');
        $billeteNuevo->nombre = 'L ' . $request->get('valor');
        $billeteNuevo->save();
        $volver = $request->get('volver', '/billetes');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/billetes';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verBillete = Billete::findOrFail($id);
        return view('Billete.details')->with('ver', $verBillete);
    }

    public function edit(string $id)
    {
        $datoBillete = Billete::findOrFail($id);
        return view('Billete.edit')->with('dato', $datoBillete);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'valor' => 'required|integer|min:1|unique:billetes,valor,' . $id,
        ]);

        $billeteActualizar = Billete::findOrFail($id);
        $billeteActualizar->valor = $request->get('valor');
        $billeteActualizar->nombre = 'L ' . $request->get('valor');
        $billeteActualizar->save();
        return redirect('/billetes')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarBillete = Billete::findOrFail($id);
        return view('Billete.eliminar')->with('eliminado', $eliminarBillete);
    }

    public function destroy(string $id)
    {
        $eliminar = Billete::findOrFail($id);
        $eliminar->delete();
        return redirect('/billetes')->with('exito', 'Registro eliminado correctamente.');
    }
}
