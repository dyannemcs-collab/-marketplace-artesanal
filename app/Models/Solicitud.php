<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitud extends Model
{
    protected $fillable = [
        'user_id',
        'producto_id',
        'cantidad',
        'detalle',
        'estado',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function comprador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
