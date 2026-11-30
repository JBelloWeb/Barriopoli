<?php

namespace App\Http\Resources;

use App\Enums\Rol;
use App\Models\User;

class AutorBlog
{
    public static function de(?User $autor): ?array
    {
        if (! $autor) {
            return null;
        }

        $esEmprendedor = $autor->rol === Rol::Emprendedor;

        return [
            'nombre' => $esEmprendedor && $autor->emprendimiento ? $autor->emprendimiento : $autor->name,
            'emprendimiento_id' => $esEmprendedor ? $autor->id : null,
        ];
    }
}
