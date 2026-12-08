<?php

namespace App\Http\Controllers;

use App\Models\Aporte;
use App\Models\Asistente;
use App\Models\AsistenciaLider;
use App\Models\Billete;
use App\Models\EstadoCuenta;
use App\Models\Lider;
use App\Models\RegistroFamilia;
use App\Models\Tesorero;
use App\Models\Utensilio;

class PanelController extends Controller
{
    public function pastor()
    {
        return view('dashboard.pastor', [
            'lideres' => Lider::orderBy('id')->get(),
            'tesoreros' => Tesorero::orderBy('id')->get(),
            'asistentes' => Asistente::orderBy('id')->get(),
            'asistencias' => AsistenciaLider::with(['lider', 'asistente'])->orderByDesc('fecha')->get(),
            'aportes' => Aporte::with('registro_familia')->orderByDesc('fecha_recibido')->get(),
            'estados' => EstadoCuenta::orderByDesc('mes')->get(),
            'totalDiezmos' => Aporte::where('tipo_aporte', 'Diezmo')->sum('cantidad'),
            'totalPrimicias' => Aporte::where('tipo_aporte', 'Primicia')->sum('cantidad'),
        ]);
    }

    public function tesorero()
    {
        return view('dashboard.tesorero', [
            'aportes' => Aporte::with('registro_familia')->orderByDesc('fecha_recibido')->get(),
            'totalDiezmos' => Aporte::where('tipo_aporte', 'Diezmo')->sum('cantidad'),
            'totalPrimicias' => Aporte::where('tipo_aporte', 'Primicia')->sum('cantidad'),
            'totalOfrendas' => Aporte::where('tipo_aporte', 'Ofrenda')->sum('cantidad'),
            'estados' => EstadoCuenta::withCount('aportes')->withSum('aportes', 'cantidad')->orderByDesc('mes')->get(),
            'billetes' => Billete::withSum('tipo_billetes', 'cantidad_billetes')->orderBy('valor')->get(),
            'familias' => RegistroFamilia::orderBy('apellido')->get(),
        ]);
    }

    public function asistente()
    {
        return view('dashboard.asistente', [
            'asistente' => Asistente::find(session('usuario_id')),
            'familias' => RegistroFamilia::orderByDesc('id')->get(),
            'lideres' => Lider::orderBy('nombre')->get(),
            'asistencias' => AsistenciaLider::with('lider')->orderByDesc('fecha')->get(),
            'utensilios' => Utensilio::with('inventario')->orderBy('nombre')->get(),
        ]);
    }
}
