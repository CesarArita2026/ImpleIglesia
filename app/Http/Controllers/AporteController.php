<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aporte;
use App\Models\RegistroFamilia;
use App\Models\Billete;
use App\Models\EstadoCuenta;
use App\Models\TipoBillete;

class AporteController extends Controller
{
    public function index()
    {
        $datosAporte = Aporte::all();
        return view('Aporte.index')->with('aportes', $datosAporte);
    }

    public function create()
    {
        return view('Aporte.create')->with('familias', RegistroFamilia::all())->with('billetes', Billete::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'registro_familia_id' => 'required|exists:registro_familias,id',
            'tipo_aporte' => 'required|in:Diezmo,Primicia,Ofrenda',
            'fecha_recibido' => 'required|date',
        ]);
        $billetes = Billete::all();
        $total = 0;
        foreach ($billetes as $billete) {
            $cantidad = (int) ($request->get('billetes', [])[$billete->id] ?? 0);
            $total = $total + ($cantidad * $billete->valor);
        }
        if ($total <= 0) {
            return back()->withErrors(['billetes' => 'Debe ingresar al menos un billete.'])->withInput();
        }
        $estadoCuenta = EstadoCuenta::firstOrCreate(['mes' => date('Y-m', strtotime($request->get('fecha_recibido')))]);

        $aporteNuevo = new Aporte();
        $aporteNuevo->registro_familia_id = $request->get('registro_familia_id');
        $aporteNuevo->tipo_aporte = $request->get('tipo_aporte');
        $aporteNuevo->fecha_recibido = $request->get('fecha_recibido');
        $aporteNuevo->cantidad = $total;
        $aporteNuevo->tesorero_id = session('usuario_id');
        $aporteNuevo->estado_cuenta_id = $estadoCuenta->id;
        $aporteNuevo->save();

        foreach ($billetes as $billete) {
            $cantidad = (int) ($request->get('billetes', [])[$billete->id] ?? 0);
            if ($cantidad > 0) {
                $fila = new TipoBillete();
                $fila->aporte_id = $aporteNuevo->id;
                $fila->billete_id = $billete->id;
                $fila->cantidad_billetes = $cantidad;
                $fila->save();
            }
        }
        $volver = $request->get('volver', '/aportes');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/aportes';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verAporte = Aporte::findOrFail($id);
        return view('Aporte.details')->with('ver', $verAporte);
    }

    public function edit(string $id)
    {
        $datoAporte = Aporte::findOrFail($id);
        $cantidades = TipoBillete::where('aporte_id', $id)->pluck('cantidad_billetes', 'billete_id');
        return view('Aporte.edit')->with('dato', $datoAporte)->with('familias', RegistroFamilia::all())->with('billetes', Billete::all())->with('cantidades', $cantidades);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'registro_familia_id' => 'required|exists:registro_familias,id',
            'tipo_aporte' => 'required|in:Diezmo,Primicia,Ofrenda',
            'fecha_recibido' => 'required|date',
        ]);
        $billetes = Billete::all();
        $total = 0;
        foreach ($billetes as $billete) {
            $cantidad = (int) ($request->get('billetes', [])[$billete->id] ?? 0);
            $total = $total + ($cantidad * $billete->valor);
        }
        if ($total <= 0) {
            return back()->withErrors(['billetes' => 'Debe ingresar al menos un billete.'])->withInput();
        }
        $estadoCuenta = EstadoCuenta::firstOrCreate(['mes' => date('Y-m', strtotime($request->get('fecha_recibido')))]);

        $aporteActualizar = Aporte::findOrFail($id);
        $aporteActualizar->registro_familia_id = $request->get('registro_familia_id');
        $aporteActualizar->tipo_aporte = $request->get('tipo_aporte');
        $aporteActualizar->fecha_recibido = $request->get('fecha_recibido');
        $aporteActualizar->cantidad = $total;
        $aporteActualizar->estado_cuenta_id = $estadoCuenta->id;
        $aporteActualizar->save();

        TipoBillete::where('aporte_id', $aporteActualizar->id)->delete();
        foreach ($billetes as $billete) {
            $cantidad = (int) ($request->get('billetes', [])[$billete->id] ?? 0);
            if ($cantidad > 0) {
                $fila = new TipoBillete();
                $fila->aporte_id = $aporteActualizar->id;
                $fila->billete_id = $billete->id;
                $fila->cantidad_billetes = $cantidad;
                $fila->save();
            }
        }
        return redirect('/aportes')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarAporte = Aporte::findOrFail($id);
        return view('Aporte.eliminar')->with('eliminado', $eliminarAporte);
    }

    public function destroy(string $id)
    {
        $eliminar = Aporte::findOrFail($id);
        $eliminar->delete();
        return redirect('/aportes')->with('exito', 'Registro eliminado correctamente.');
    }
}
