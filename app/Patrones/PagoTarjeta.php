<?php
namespace App\Patrones;
class PagoTarjeta implements MetodoPago { function estado(): string { return 'Pagado (simulado)'; } function enlace(int $pedido, float $total): ?string { return null; } }
