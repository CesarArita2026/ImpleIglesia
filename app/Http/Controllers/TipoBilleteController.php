<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoBillete;
use App\Models\Aporte;
use App\Models\Billete;

class TipoBilleteController extends Controller
{
    public function index()
    {
        $datosTipoBillete = TipoBillete::all();
        return view('TipoBillete.index')->with('tipobilletes', $datosTipoBillete);
    }

    public function create()
    {
        return view('TipoBillete.create')->with('aportes', Aporte::all())->with('billetes', Billete::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'aporte_id' => 'required|exists:aportes,id',
            'billete_id' => 'required|exists:billetes,id',
            'cantidad_billetes' => 'required|integer|min:1',
        ]);

        $tipobilleteNuevo = new TipoBillete();
        $tipobilleteNuevo->aporte_id = $request->get('aporte_id');
        $tipobilleteNuevo->billete_id = $request->get('billete_id');
        $tipobilleteNuevo->cantidad_billetes = $request->get('cantidad_billetes');
        $tipobilleteNuevo->save();
        $tipobilleteNuevo->aporte->recalcularTotal();
        $volver = $request->get('volver', '/tipobilletes');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/tipobilletes';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verTipoBillete = TipoBillete::findOrFail($id);
        return view('TipoBillete.details')->with('ver', $verTipoBillete);
    }

    public function edit(string $id)
    {
        $datoTipoBillete = TipoBillete::findOrFail($id);
        return view('TipoBillete.edit')->with('dato', $datoTipoBillete)->with('aportes', Aporte::all())->with('billetes', Billete::all());
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'aporte_id' => 'required|exists:aportes,id',
            'billete_id' => 'required|exists:billetes,id',
            'cantidad_billetes' => 'required|integer|min:1',
        ]);

        $tipobilleteActualizar = TipoBillete::findOrFail($id);
        $tipobilleteActualizar->aporte_id = $request->get('aporte_id');
        $tipobilleteActualizar->billete_id = $request->get('billete_id');
        $tipobilleteActualizar->cantidad_billetes = $request->get('cantidad_billetes');
        $tipobilleteActualizar->save();
        $tipobilleteActualizar->aporte->recalcularTotal();
        return redirect('/tipobilletes')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarTipoBillete = TipoBillete::findOrFail($id);
        return view('TipoBillete.eliminar')->with('eliminado', $eliminarTipoBillete);
    }

    public function destroy(string $id)
    {
        $eliminar = TipoBillete::findOrFail($id);
        $aporte = $eliminar->aporte;
        $eliminar->delete();
        $aporte->recalcularTotal();
        return redirect('/tipobilletes')->with('exito', 'Registro eliminado correctamente.');
    }
}
