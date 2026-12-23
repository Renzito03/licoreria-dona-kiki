<?php
namespace App\Patrones;
class CreadorRegistrado extends CreadorRebaja { function crear(): Rebaja { return new RebajaRegistrado; } }
