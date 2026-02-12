<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'imagen'
    ];

    public function getImagenUrlAttribute()
    {
        if ($this->imagen && Storage::exists('public/' . $this->imagen)) {
            return asset('storage/' . $this->imagen);
        }
        return asset('img/default-avatar.png');
    }

    public function getNombreCompletoAttribute()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }
}