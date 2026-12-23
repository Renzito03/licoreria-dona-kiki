<?php
namespace App\Http\Controllers;
use App\Models\{User,Producto,Categoria,Pedido,Ajuste}; use App\Patrones\{Carrito,ProductoRepo,Subtotal,ConEnvio,CreadorRebaja};
use Illuminate\Http\Request; use Illuminate\Support\Facades\{Auth,DB}; use Illuminate\Validation\ValidationException;
class TiendaController extends Controller {
 function __construct(private ProductoRepo $repo){}
 function inicio(Request $r){
  return view('catalogo',['productos'=>$this->repo->catalogo($r->q,$r->integer('cat')?:null),'categorias'=>Categoria::withCount('productos')->get()]+$this->cuenta());
 }
 function registrar(Request $r){
  $d=$r->validate(['name'=>'required|max:60','email'=>'required|email|unique:users','password'=>'required|min:6','mayor'=>'accepted']);
  unset($d['mayor']); Auth::login(User::create($d)); $r->session()->regenerate(); return redirect('/')->with('ok','Cuenta creada. Ya tienes tus rebajas.');
 }
 function ingresar(Request $r){
  if(!Auth::attempt($r->only('email','password'))) return back()->withErrors(['email'=>'Correo o contraseña incorrectos.']);
  $r->session()->regenerate(); return redirect()->intended('/');
 }
 function salir(Request $r){ Auth::logout(); $r->session()->invalidate(); return redirect('/'); }
 function agregar(Request $r, Producto $producto){
  $d=$r->validate(['cantidad'=>'required|integer|between:-1,1']); Carrito::get()->agregar($producto->id,$d['cantidad']); return back();
 }
 function quitar(int $id){ Carrito::get()->quitar($id); return back(); }
 private function cuenta(){
  $c=Carrito::get()->items(); $lista=$this->repo->porIds(array_keys($c)); $regla=CreadorRebaja::para(Auth::check())->crear();
  $sub=$lista->sum(fn($p)=>$p->precio*$c[$p->id]); $rebaja=$lista->sum(fn($p)=>$regla->porUnidad($p->categoria->rebaja)*$c[$p->id]);
  $envio=Ajuste::valor('envio'); $total=(new ConEnvio(new Subtotal($sub-$rebaja),$envio))->total();
  return compact('c','lista','sub','rebaja','envio','total');
 }
function enviar(Request $r){
 $d=$r->validate([
  'direccion'=>'nullable|max:200',
  'lat'=>'nullable|numeric|between:-90,90',
  'lng'=>'nullable|numeric|between:-180,180',
  'mayor'=>'accepted'
 ]);
 $x=$this->cuenta(); if($x['lista']->isEmpty()) return back();
 foreach($x['lista'] as $p) if($p->stock<$x['c'][$p->id]) throw ValidationException::withMessages(['stock'=>"Solo quedan $p->stock de $p->nombre."]);
 $dir=trim((string)($d['direccion']??''));
 if($dir==='' && !empty($d['lat']) && !empty($d['lng'])) $dir="Ubicación GPS ({$d['lat']}, {$d['lng']})";
 if($dir==='') $dir='No especificada';
 $pedido=DB::transaction(function() use($d,$dir,$x){
  $pedido=Pedido::create([
   'user_id'=>Auth::id(),
   'direccion'=>$dir,
   'lat'=>$d['lat'] ?? null,
   'lng'=>$d['lng'] ?? null,
   'envio'=>$x['envio'],
   'total'=>$x['total']
  ]);
  foreach($x['lista'] as $p) $pedido->detalles()->create(['producto_id'=>$p->id,'cantidad'=>$x['c'][$p->id],'precio'=>$p->precio]);
  return $pedido;
 });
 $t="Hola Doña Kiki, pedido $pedido->id:\n";
 foreach($x['lista'] as $p) $t.=$x['c'][$p->id]." x $p->nombre\n";
 $t.="Rebaja: Bs {$x['rebaja']}\nEnvío: Bs {$x['envio']}\nTotal: Bs {$x['total']}\nEntrega: {$dir}";
 if(!empty($d['lat']) && !empty($d['lng'])){
  $t.="\nMapa: https://maps.google.com/?q={$d['lat']},{$d['lng']}";
 }
 Carrito::get()->vaciar(); return redirect()->away('https://wa.me/59169000097?text='.rawurlencode($t));
}


}
