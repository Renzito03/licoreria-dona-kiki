<?php
namespace App\Patrones;
class ConEnvio implements Precio { function __construct(private Precio $base, private float $envio){} function total(): float { return $this->base->total()+$this->envio; } }
