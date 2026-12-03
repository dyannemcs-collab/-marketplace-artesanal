<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'categoria',
        'precio',
        'stock',
        'descripcion',
        'imagen',
        'user_id',
    ];

    public function artesano(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
