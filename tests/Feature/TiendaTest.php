<?php
namespace Tests\Feature;
use App\Models\User; use Illuminate\Foundation\Testing\RefreshDatabase; use Tests\TestCase;
class TiendaTest extends TestCase {
 use RefreshDatabase; protected $seed = true;
 private function cliente(){ return User::create(['name'=>'Ana','email'=>'ana@x.com','password'=>'secreto1']); }
 public function test_catalogo_muestra_productos(){ $this->get('/')->assertOk()->assertSee('Singani'); }
 public function test_menor_de_edad_no_se_registra(){ $this->post('/registro',['name'=>'A','email'=>'a@x.com','password'=>'secreto1'])->assertSessionHasErrors('mayor'); }
 public function test_cliente_no_entra_a_administrar(){ $this->actingAs($this->cliente())->get('/admin')->assertForbidden(); }
 private function pedir(){ $this->post('/carrito/1',['cantidad'=>1]); return $this->post('/enviar',['direccion'=>'Calle 1','mayor'=>'on']); }
 public function test_invitado_pide_sin_rebaja(){ $this->pedir()->assertRedirectContains('wa.me/59169000097'); $this->assertDatabaseHas('pedidos',['total'=>21]); }
 public function test_registrado_paga_un_boliviano_menos_en_agua(){ $this->actingAs($this->cliente()); $this->pedir(); $this->assertDatabaseHas('pedidos',['total'=>20]); }
 public function test_restar_quita_del_carrito(){ $this->post('/carrito/1',['cantidad'=>1]); $this->post('/carrito/1',['cantidad'=>-1])->assertSessionMissing('carrito.1'); }
}
