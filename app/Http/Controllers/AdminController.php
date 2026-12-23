<?php
namespace App\Http\Controllers;
use App\Models\{Producto,Categoria,Pedido,Ajuste}; use Illuminate\Http\Request;
class AdminController extends Controller {
 private function soloAdmin(){ abort_unless(auth()->user()->rol==='admin',403); }
 private function datos(Request $r){ return $r->validate(['categoria_id'=>'required|exists:categorias,id','nombre'=>'required|max:80','precio'=>'required|numeric|min:1','stock'=>'required|integer|min:0','imagen'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']); }
 private function conFoto(Request $r){
  $d=$this->datos($r); if($f=$r->file('imagen')){ $n=uniqid().'.'.$f->extension(); $f->move(public_path('img'),$n); $d['imagen']=$n; } return $d;
 }
 function index(){ $this->soloAdmin(); return view('admin',['productos'=>Producto::all(),'categorias'=>Categoria::all(),'pedidos'=>Pedido::latest()->get()]); }
 function crear(Request $r){ $this->soloAdmin(); Producto::create($this->conFoto($r)); return back()->with('ok','Producto creado.'); }
 function editar(Request $r, Producto $producto){ $this->soloAdmin(); $producto->update($this->conFoto($r)); return back()->with('ok','Cambios guardados.'); }
 function borrar(Producto $producto){ $this->soloAdmin(); $producto->delete(); return back()->with('ok','Producto eliminado.'); }
 function ajustes(Request $r){ $this->soloAdmin(); foreach($r->validate(['envio'=>'required|numeric|min:0']) as $k=>$v) Ajuste::where('clave',$k)->update(['valor'=>$v]); return back()->with('ok','Valores guardados.'); }
 function categoria(Request $r){
  $this->soloAdmin(); $d=$r->validate(['nombre'=>'required|max:40','rebaja'=>'required|numeric|min:0']);
  Categoria::updateOrCreate(['nombre'=>$d['nombre']],$d); return back()->with('ok','Categoría guardada.');
 }
}
