<?php
namespace App\Patrones;
class CajaWhatsapp extends Caja { function pago(): MetodoPago { return new PagoWhatsapp; } }
