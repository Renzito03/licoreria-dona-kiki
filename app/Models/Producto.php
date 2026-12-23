<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Producto extends Model { protected $guarded=[]; use \Illuminate\Database\Eloquent\SoftDeletes; public $timestamps=false; function categoria(){ return $this->belongsTo(Categoria::class); } }
