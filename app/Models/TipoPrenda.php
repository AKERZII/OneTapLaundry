<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TipoPrenda extends Model
{
    protected $table = 'tipo_prendas';
    public $timestamps = false;
    protected $fillable = ['nombre','estado'];
}