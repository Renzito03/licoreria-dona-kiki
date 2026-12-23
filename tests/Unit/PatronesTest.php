<?php
namespace Tests\Unit;
use App\Patrones\{Subtotal,ConEnvio,CreadorRebaja,SinRebaja,RebajaRegistrado,Carrito}; use PHPUnit\Framework\TestCase;
class PatronesTest extends TestCase {
 public function test_invitado_sin_rebaja(){ $this->assertEquals(0,(new SinRebaja)->porUnidad(3)); }
 public function test_registrado_con_rebaja(){ $this->assertEquals(3,(new RebajaRegistrado)->porUnidad(3)); }
 public function test_envio_se_suma(){ $this->assertEquals(115,(new ConEnvio(new Subtotal(100),15))->total()); }
 public function test_fabrica_invitado(){ $this->assertInstanceOf(SinRebaja::class,CreadorRebaja::para(false)->crear()); }
 public function test_fabrica_registrado(){ $this->assertInstanceOf(RebajaRegistrado::class,CreadorRebaja::para(true)->crear()); }
 public function test_carrito_unico(){ $this->assertSame(Carrito::get(),Carrito::get()); }
}
