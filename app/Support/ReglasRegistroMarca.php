<?php

namespace App\Support;

class ReglasRegistroMarca
{
    public static function reglas(): array
    {
        return [
            'nombre_marca' => 'required|string|max:100|unique:marcas,nombre_marca',
            'nif' => 'required|string|size:9',
            'razon_social' => 'required|string|max:150',
            'direccion' => 'required|string|max:255',
            'correo_contacto' => 'required|email|max:254',
            'descripcion_marca' => 'required|string',
            'gastos_envio' => 'required|numeric|min:0|max:9999.99|decimal:0,2',
        ];
    }
}