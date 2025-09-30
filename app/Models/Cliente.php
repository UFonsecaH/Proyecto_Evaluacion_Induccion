<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = ['nombre', 'apellido', 'email', 'telefono', 'email_original'];

    /**
     * Get the pedidos for the cliente.
     */
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    /**
     * Get the email attribute (hashed in DB, displayed normally).
     */
    public function getEmailAttribute($value)
    {
        // For display purposes, we'll store the original email in a separate field
        // or we can hash it but still return the original for display
        return $this->getOriginal('email_original') ?? $value;
    }

    /**
     * Set the email attribute (hash it in DB).
     */
    public function setEmailAttribute($value)
    {
        // Store the original email for display
        $this->attributes['email_original'] = $value;
        // Store the hashed email in the main email field
        $this->attributes['email'] = hash('sha256', $value);
    }

}
