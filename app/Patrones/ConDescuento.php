<?php
namespace App\Patrones;
class ConDescuento implements Precio { function __construct(private Precio $base, private float $porcentaje){} function total(): float { return round($this->base->total()*(1-$this->porcentaje/100),2); } }
