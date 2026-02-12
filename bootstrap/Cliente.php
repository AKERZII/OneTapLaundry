<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
    
    // Tabla REAL: 'clientes'
    protected $table = 'clientes';  // ← Correcto según tu SQL
    
    public $timestamps = false;
    
}