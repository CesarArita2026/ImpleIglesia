<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $fillable = [
        'fecha_entrada',
        'stock',
    ];

    public function utensilios()
    {
        return $this->hasMany(Utensilio::class);
    }
}
