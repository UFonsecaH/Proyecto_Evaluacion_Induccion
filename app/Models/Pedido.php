<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'producto',
        'precio',
        'cantidad',
        'total',
        'estado',
        'fecha_pedido'
    ];

    protected $casts = [
        'fecha_pedido' => 'datetime',
        'precio' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    /**
     * Get the cliente that owns the pedido.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
