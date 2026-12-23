<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Categoria extends Model { protected $guarded=[]; public $timestamps=false; function productos(){ return $this->hasMany(Producto::class); } }
