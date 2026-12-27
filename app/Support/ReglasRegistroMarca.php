<?php

namespace App\Support;

class ReglasRegistroMarca
{
    public static function reglas(): array
    {
        return [
            'nombre_marca' => 'required|string',
            'nif' => 'required|string|size:9',
            'descripcion_marca' => 'required|string',
            'gastos_envio' => 'required|numeric|min:0.01|decimal:0,2',
        ];
    }
}