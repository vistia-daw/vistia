<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'talla',
    'color',
    'precio',
    'stock'
])]

class Variante extends Model
{
    public function producto():BelongsTo {
        return $this->belongsTo(Producto::class);
    }
}
