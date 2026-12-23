<?php
namespace App\Patrones;
use App\Models\Producto;
class ProductoRepo {
 function catalogo(?string $q=null, ?int $cat=null) { return Producto::with('categoria')->when($q, fn($c)=>$c->where('nombre','like',"%$q%"))->when($cat, fn($c)=>$c->where('categoria_id',$cat))->orderBy('nombre')->get(); }
 function porIds(array $ids) { return Producto::findMany($ids); }
}
