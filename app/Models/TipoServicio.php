<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
    protected $table = 'tipos_servicio';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'estado'
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'tipo_servicio_id');
    }

    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }
}