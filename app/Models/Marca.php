<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function productos(): HasMany{
        return $this->hasMany(Producto::class);
    }

}
