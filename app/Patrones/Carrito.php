<?php
namespace App\Patrones;
final class Carrito {
 private static ?Carrito $uno = null;
 private function __construct(){}
 static function get(): self { return self::$uno ??= new self; }
 function items(): array { return session('carrito', []); }
 function agregar(int $id, int $n): void { $c=$this->items(); $c[$id]=($c[$id]??0)+$n; if($c[$id]<1) unset($c[$id]); session(['carrito'=>$c]); }
 function quitar(int $id): void { session()->forget("carrito.$id"); }
 function vaciar(): void { session()->forget('carrito'); }
}
