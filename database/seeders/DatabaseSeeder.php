<?php
namespace Database\Seeders;
use App\Models\{User,Categoria,Producto,Ajuste}; use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::create(['name'=>'Doña Kiki','email'=>'admin@kiki.com','password'=>'Kiki2026','rol'=>'admin']);
  Ajuste::create(['clave'=>'envio','valor'=>15]);
  foreach ([['Agua',1,['Agua 500 ml'=>6]],['Vinos',3,['Vino tinto'=>60,'Vino blanco'=>55]],['Cervezas',3,['Cerveza six pack'=>48]],['Tragos',0,['Singani'=>50,'Ron añejo'=>75,'Whisky'=>160]]] as [$c,$r,$lista]) {
   $cat = Categoria::create(['nombre'=>$c,'rebaja'=>$r]);
   foreach ($lista as $n=>$p) Producto::create(['categoria_id'=>$cat->id,'nombre'=>$n,'precio'=>$p,'stock'=>20]);
  }
 }
}
