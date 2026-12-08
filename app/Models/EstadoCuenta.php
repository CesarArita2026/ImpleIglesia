<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class EstadoCuenta extends Model
{
    protected $fillable = [
        'mes',
        'total',
        'diez_por_ciento',
        'fecha_reporte',
    ];

    public function aportes()
    {
        return $this->hasMany(Aporte::class);
    }

    // Convierte "2026-11" en "Noviembre 2026"
    public function getNombreMesAttribute()
    {
        $fecha = Carbon::createFromFormat('Y-m-d', $this->mes . '-01');

        return ucfirst($fecha->locale('es')->translatedFormat('F Y'));
    }
}
