<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPrenda extends Model
{
    protected $table = 'tipo_prendas';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'estado'
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'tipo_prenda_id');
    }

    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }
}