<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    
    public $timestamps = false;
    
    protected $fillable = [
        'cliente_id',
        'fecha',
        'iva',
        'descuento',
        'total',
        'estado'
    ];

    // Relación con cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}