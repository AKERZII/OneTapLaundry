<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Producto extends Model
{
    protected $table = 'productos';
    public $timestamps = false;
    protected $fillable = [
        'nombre','descripcion','categoria_id','tipo_prenda_id',
        'tipo_servicio_id','precio','existencia','descuento','estado'
    ];
    public function categoria() {
        return $this->belongsTo('App\Models\Categoria','categoria_id');
    }
    public function tipoPrenda() {
        return $this->belongsTo('App\Models\TipoPrenda','tipo_prenda_id');
    }
    public function tipoServicio() {
        return $this->belongsTo('App\Models\TipoServicio','tipo_servicio_id');
    }
}