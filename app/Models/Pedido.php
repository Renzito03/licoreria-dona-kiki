<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pedido extends Model { protected $guarded=[]; function detalles(){ return $this->hasMany(Detalle::class); } }
