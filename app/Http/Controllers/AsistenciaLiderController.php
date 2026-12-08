<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsistenciaLider;
use App\Models\Lider;

class AsistenciaLiderController extends Controller
{
    public function index()
    {
        $datosAsistenciaLider = AsistenciaLider::all();
        return view('AsistenciaLider.index')->with('asistencias', $datosAsistenciaLider);
    }

    public function create()
    {
        return view('AsistenciaLider.create')->with('lideres', Lider::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'lider_id' => 'required|exists:liders,id',
            'fecha' => 'required|date',
        ]);

        $asistenciaNuevo = new AsistenciaLider();
        $asistenciaNuevo->lider_id = $request->get('lider_id');
        $asistenciaNuevo->fecha = $request->get('fecha');
        $asistenciaNuevo->asistente_id = session('usuario_id');
        $asistenciaNuevo->asistencia = 'Presente';
        $asistenciaNuevo->save();
        $volver = $request->get('volver', '/asistencias');
        if (! str_starts_with($volver, '/') || str_starts_with($volver, '//')) {
            $volver = '/asistencias';
        }
        return redirect($volver)->with('exito', 'Registro guardado correctamente.');
    }

    public function show(string $id)
    {
        $verAsistenciaLider = AsistenciaLider::findOrFail($id);
        return view('AsistenciaLider.details')->with('ver', $verAsistenciaLider);
    }

    public function edit(string $id)
    {
        $datoAsistenciaLider = AsistenciaLider::findOrFail($id);
        return view('AsistenciaLider.edit')->with('dato', $datoAsistenciaLider)->with('lideres', Lider::all());
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'lider_id' => 'required|exists:liders,id',
            'fecha' => 'required|date',
        ]);

        $asistenciaActualizar = AsistenciaLider::findOrFail($id);
        $asistenciaActualizar->lider_id = $request->get('lider_id');
        $asistenciaActualizar->fecha = $request->get('fecha');
        $asistenciaActualizar->save();
        return redirect('/asistencias')->with('exito', 'Registro actualizado correctamente.');
    }

    public function verEliminar(string $id)
    {
        $eliminarAsistenciaLider = AsistenciaLider::findOrFail($id);
        return view('AsistenciaLider.eliminar')->with('eliminado', $eliminarAsistenciaLider);
    }

    public function destroy(string $id)
    {
        $eliminar = AsistenciaLider::findOrFail($id);
        $eliminar->delete();
        return redirect('/asistencias')->with('exito', 'Registro eliminado correctamente.');
    }
}
