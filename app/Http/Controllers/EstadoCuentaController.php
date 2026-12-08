<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EstadoCuenta;

class EstadoCuentaController extends Controller
{
    public function index()
    {
        $datosEstadoCuenta = EstadoCuenta::all();
        return view('EstadoCuenta.index')->with('estados', $datosEstadoCuenta);
    }

    public function create()
    {
        return view('EstadoCuenta.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mes' => 'required|date_format:Y-m|unique:estado_cuentas,mes',
        ]);

        $estadoNuevo = new EstadoCuenta();
        $estadoNuevo->mes = $request->get('mes');
        $estadoNuevo->save();
        $volver = $request->get('volver', '/estadocuentas');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/estadocuentas';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verEstadoCuenta = EstadoCuenta::findOrFail($id);
        return view('EstadoCuenta.details')->with('ver', $verEstadoCuenta);
    }

    public function edit(string $id)
    {
        $datoEstadoCuenta = EstadoCuenta::findOrFail($id);
        return view('EstadoCuenta.edit')->with('dato', $datoEstadoCuenta);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'mes' => 'required|date_format:Y-m|unique:estado_cuentas,mes,' . $id,
        ]);

        $estadoActualizar = EstadoCuenta::findOrFail($id);
        $estadoActualizar->mes = $request->get('mes');
        $estadoActualizar->save();
        return redirect('/estadocuentas')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarEstadoCuenta = EstadoCuenta::findOrFail($id);
        return view('EstadoCuenta.eliminar')->with('eliminado', $eliminarEstadoCuenta);
    }

    public function destroy(string $id)
    {
        $eliminar = EstadoCuenta::findOrFail($id);
        $eliminar->delete();
        return redirect('/estadocuentas')->with('exito', 'Registro eliminado correctamente.');
    }

    public function reporte(string $id)
    {
        $estadoCuenta = EstadoCuenta::findOrFail($id);
        $aportes = $estadoCuenta->aportes()->with('registro_familia')->orderBy('fecha_recibido')->get();

        $total = $aportes->sum('cantidad');
        $diezPorCiento = round($total * 0.10, 2);

        $estadoCuenta->total = $total;
        $estadoCuenta->diez_por_ciento = $diezPorCiento;
        $estadoCuenta->fecha_reporte = date('Y-m-d');
        $estadoCuenta->save();

        $filas = [];
        foreach ($aportes as $aporte) {
            $filas[] = [
                $aporte->registro_familia->apellido,
                $aporte->tipo_aporte,
                (string) $aporte->fecha_recibido,
                'L ' . number_format($aporte->cantidad, 2),
            ];
        }

        return response()->json([
            'mes' => $estadoCuenta->nombre_mes,
            'total' => number_format($total, 2),
            'diezPorCiento' => number_format($diezPorCiento, 2),
            'filas' => $filas,
        ]);
    }
}
