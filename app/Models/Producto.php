<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nombre_producto',
    'material_producto',
    'descripcion',
    'categoria_id'
])]

class Producto extends Model
{
    use SoftDeletes;
    public function categoria(): BelongsTo {
        return $this->belongsTo(Categoria::class);
    }

    public function marca(): BelongsTo{

        return $this->belongsTo(Marca::class);
    }

    public function variantes(): HasMany{
        return $this->hasMany(Variante::class);
    }

    public function imagenes():HasMany {
        return $this->hasMany(Imagen::class);
    }
}
