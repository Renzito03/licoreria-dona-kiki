<?php
namespace App\Patrones;
abstract class CreadorRebaja {
 abstract function crear(): Rebaja;
 static function para(bool $registrado): CreadorRebaja { return $registrado ? new CreadorRegistrado : new CreadorInvitado; }
}
