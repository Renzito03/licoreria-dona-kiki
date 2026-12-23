<?php
namespace App\Patrones;
class CreadorInvitado extends CreadorRebaja { function crear(): Rebaja { return new SinRebaja; } }
