<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Detalle extends Model { protected $guarded=[]; public $timestamps=false; function producto(){ return $this->belongsTo(Producto::class)->withTrashed(); } }
