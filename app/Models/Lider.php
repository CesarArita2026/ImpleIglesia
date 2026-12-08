<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lider extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
    ];

    public function asistencia_liders()
    {
        return $this->hasMany(AsistenciaLider::class);
    }
}
