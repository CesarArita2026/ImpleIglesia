<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistente extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'contrasena',
        'pastor_id',
    ];

    protected $hidden = ['contrasena'];

    public function pastor()
    {
        return $this->belongsTo(Pastor::class);
    }

    public function registro_familias()
    {
        return $this->hasMany(RegistroFamilia::class);
    }

    public function asistencia_liders()
    {
        return $this->hasMany(AsistenciaLider::class);
    }
}
