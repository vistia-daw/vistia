<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'nombre_marca',
    'nif',
    'razon_social',
    'direccion',
    'correo_contacto',
    'descripcion_marca',
    'logo',
    'gastos_envio'
])]

class Marca extends Model {

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

}
