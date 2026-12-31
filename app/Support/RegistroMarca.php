<?php

namespace App\Support;

use App\Models\User;
use App\Models\Marca;

class RegistroMarca
{
    public static function guardar(User $usuario, array $datos): Marca
    {
        return $usuario->marcas()->create($datos);
    }
}