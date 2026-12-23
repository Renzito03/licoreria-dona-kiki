<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ajuste extends Model { protected $guarded=[]; public $timestamps=false; public $incrementing=false; protected $primaryKey='clave'; protected $keyType='string'; static function valor(string $c): float { return (float) static::find($c)?->valor; } }
