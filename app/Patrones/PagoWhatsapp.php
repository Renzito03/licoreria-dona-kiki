<?php
namespace App\Patrones;
class PagoWhatsapp implements MetodoPago {
 function estado(): string { return 'Pendiente de pago'; }
 function enlace(int $pedido, float $total): ?string { return 'https://wa.me/59169000097?text='.rawurlencode("Hola Doña Kiki, quiero pagar el pedido $pedido de Bs $total"); }
}
