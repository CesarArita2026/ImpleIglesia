<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pastor extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'contrasena',
    ];

    protected $hidden = ['contrasena'];

    public function tesoreros()
    {
        return $this->hasMany(Tesorero::class);
    }

    public function asistentes()
    {
        return $this->hasMany(Asistente::class);
    }
}
