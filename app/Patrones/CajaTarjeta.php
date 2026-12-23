<?php
namespace App\Patrones;
class CajaTarjeta extends Caja { function pago(): MetodoPago { return new PagoTarjeta; } }
