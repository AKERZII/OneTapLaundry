<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Cliente extends Model
{
    protected $table = 'clientes';
    public $timestamps = false;

    protected $fillable = [
        'nombres',
        'apellidos',
        'correo',
        'direccion',
        'telefono',
        'avatar'  // ← CORREGIDO: la columna en BD se llama 'avatar'
    ];

    // Accessors
    public function getNombreCompletoAttribute()
    {
        return trim($this->nombres . ' ' . $this->apellidos);
    }

    public function getAvatarUrlAttribute()  // ← Accessor para la URL
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }
        return asset('img/default-avatar.png');
    }

    public function getTieneAvatarAttribute()  // ← Verifica si tiene avatar
    {
        return !empty($this->avatar) && Storage::disk('public')->exists($this->avatar);
    }

    // Relaciones
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'cliente_id');
    }
}