<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administradores';
    
    /**
     * Indica si el modelo debe usar timestamps
     * @var bool
     */
    public $timestamps = false;
    
    /**
     * Los atributos que se pueden asignar masivamente
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombres',
        'apellidos',
        'correo',
        'usuario',
        'contraseña',
        'rol',
        'estado'
    ];

    /**
     * Los atributos que deben estar ocultos para arrays
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'contraseña'
    ];

    /**
     * Get the estado as a human-readable string.
     *
     * @return string
     */
    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }

    /**
     * Get the estado badge class.
     *
     * @return string
     */
    public function getEstadoBadgeAttribute()
    {
        return $this->estado 
            ? 'bg-green-100 text-green-800 px-2 py-1 rounded text-xs'
            : 'bg-red-100 text-red-800 px-2 py-1 rounded text-xs';
    }
}