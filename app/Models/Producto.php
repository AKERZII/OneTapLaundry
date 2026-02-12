<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    protected $table = 'productos';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria_id',
        'tipo_prenda_id',
        'tipo_servicio_id',
        'precio',
        'existencia',
        'descuento',
        'estado',
        'imagen1',
        'imagen2',
        'imagen3'
    ];

    public function categoria() {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
    
    public function tipoPrenda() {
        return $this->belongsTo(TipoPrenda::class, 'tipo_prenda_id');
    }
    
    public function tipoServicio() {
        return $this->belongsTo(TipoServicio::class, 'tipo_servicio_id');
    }

    public function getImagen1UrlAttribute()
    {
        if ($this->imagen1 && Storage::exists('public/' . $this->imagen1)) {
            return asset('storage/' . $this->imagen1);
        }
        return asset('img/no-image.png');
    }

    public function getImagen2UrlAttribute()
    {
        if ($this->imagen2 && Storage::exists('public/' . $this->imagen2)) {
            return asset('storage/' . $this->imagen2);
        }
        return asset('img/no-image.png');
    }

    public function getImagen3UrlAttribute()
    {
        if ($this->imagen3 && Storage::exists('public/' . $this->imagen3)) {
            return asset('storage/' . $this->imagen3);
        }
        return asset('img/no-image.png');
    }

    public function getTieneImagenesAttribute()
    {
        return !empty($this->imagen1) || !empty($this->imagen2) || !empty($this->imagen3);
    }

    public function getPrecioFormateadoAttribute()
    {
        return '$' . number_format($this->precio, 2);
    }

    public function getDescuentoFormateadoAttribute()
    {
        return $this->descuento . '%';
    }

    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }

    public function getEstadoColorAttribute()
    {
        return $this->estado ? 'green' : 'red';
    }
}