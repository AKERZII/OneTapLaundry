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
        'imagen'  // Columna JSON que almacena array de rutas
    ];

    protected $casts = [
        'imagen' => 'array',  // Convierte automáticamente JSON a array
        'estado' => 'boolean',
        'precio' => 'float',
        'descuento' => 'float'
    ];

    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function tipoPrenda()
    {
        return $this->belongsTo(TipoPrenda::class, 'tipo_prenda_id');
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'tipo_servicio_id');
    }

    // Accessors para imágenes
    public function getImagenesUrlAttribute()
    {
        if (empty($this->imagen)) {
            return [
                asset('img/no-image.png'),
                asset('img/no-image.png'),
                asset('img/no-image.png')
            ];
        }

        $imagenes = is_array($this->imagen) ? $this->imagen : [];
        $urls = [];

        for ($i = 0; $i < 3; $i++) {
            if (isset($imagenes[$i]) && $imagenes[$i] && Storage::disk('public')->exists($imagenes[$i])) {
                $urls[] = asset('storage/' . $imagenes[$i]);
            } else {
                $urls[] = asset('img/no-image.png');
            }
        }

        return $urls;
    }

    public function getImagen1UrlAttribute()
    {
        return $this->imagenes_url[0];
    }

    public function getImagen2UrlAttribute()
    {
        return $this->imagenes_url[1];
    }

    public function getImagen3UrlAttribute()
    {
        return $this->imagenes_url[2];
    }

    public function getTieneImagenesAttribute()
    {
        return !empty($this->imagen) && count(array_filter($this->imagen)) > 0;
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

    public function getEstadoBadgeAttribute()
    {
        return $this->estado
            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
            : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
    }
}