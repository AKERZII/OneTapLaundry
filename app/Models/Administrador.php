<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Administrador extends Model
{
    protected $table = 'administradores';
    public $timestamps = false;
    
    protected $fillable = [
        'nombres',
        'apellidos',
        'correo',
        'usuario',
        'contraseña',
        'rol',
        'estado',
        'imagen'
    ];

    protected $hidden = ['contraseña'];

    /**
     * Accesor para la URL de la imagen
     */
    public function getImagenUrlAttribute()
    {
        if ($this->imagen && Storage::disk('public')->exists($this->imagen)) {
            return asset('storage/' . $this->imagen);
        }
        return asset('img/default-admin.png');
    }

    /**
     * Nombre completo
     */
    public function getNombreCompletoAttribute()
    {
        return trim($this->nombres . ' ' . $this->apellidos);
    }

    /**
     * Estado como texto
     */
    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }

    /**
     * Badge de estado
     */
    public function getEstadoBadgeAttribute()
    {
        return $this->estado 
            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
            : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
    }
}