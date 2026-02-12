<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $table = 'colores';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'codigo_hex',
        'estado'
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

    /**
     * Get the color preview HTML.
     *
     * @return string
     */
    public function getPreviewAttribute()
    {
        if ($this->codigo_hex) {
            return '<div class="w-6 h-6 rounded-full border border-gray-300" style="background-color: ' . $this->codigo_hex . '"></div>';
        }
        return '<div class="w-6 h-6 rounded-full bg-gray-200 border border-gray-300"></div>';
    }
}