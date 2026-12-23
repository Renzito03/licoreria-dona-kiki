<?php
namespace App\Patrones;
abstract class Caja {
 abstract function pago(): MetodoPago;
 static function para(string $m): Caja { return $m === 'tarjeta' ? new CajaTarjeta : new CajaWhatsapp; }
}
