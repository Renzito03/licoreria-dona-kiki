<?php
namespace App\Patrones;
class Subtotal implements Precio { function __construct(private float $monto){} function total(): float { return $this->monto; } }
