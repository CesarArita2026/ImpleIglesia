<?php

namespace App\Support;

use App\Models\Asistente;
use App\Models\Pastor;
use App\Models\Tesorero;

class Usuarios
{
    // Revisa si ya existe un usuario con ese nombre (pastor, tesorero o asistente).
    // Al editar se manda el rol y el id para no contar al mismo usuario.
    public static function nombreOcupado($nombre, $rol = null, $id = null)
    {
        $pastores = Pastor::where('nombre', $nombre);
        $tesoreros = Tesorero::where('nombre', $nombre);
        $asistentes = Asistente::where('nombre', $nombre);

        if ($rol == 'pastor') {
            $pastores->where('id', '!=', $id);
        }
        if ($rol == 'tesorero') {
            $tesoreros->where('id', '!=', $id);
        }
        if ($rol == 'asistente') {
            $asistentes->where('id', '!=', $id);
        }

        return $pastores->exists() || $tesoreros->exists() || $asistentes->exists();
    }
}
