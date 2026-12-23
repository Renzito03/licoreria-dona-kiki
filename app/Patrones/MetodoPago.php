<?php
namespace App\Patrones;
interface MetodoPago { function estado(): string; function enlace(int $pedido, float $total): ?string; }
