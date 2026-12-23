<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', fn(Blueprint $t) => $t->string('rol')->default('cliente'));
  Schema::create('categorias', function(Blueprint $t){ $t->id(); $t->string('nombre')->unique(); $t->decimal('rebaja',8,2)->default(0); });
  Schema::create('productos', function(Blueprint $t){ $t->id(); $t->foreignId('categoria_id')->constrained(); $t->string('nombre',80); $t->decimal('precio',8,2); $t->unsignedInteger('stock'); $t->string('imagen')->nullable(); $t->softDeletes(); });
  Schema::create('pedidos', function(Blueprint $t){ $t->id(); $t->foreignId('user_id')->nullable()->constrained(); $t->string('direccion'); $t->string('estado')->default('Enviado por WhatsApp'); $t->decimal('envio',8,2); $t->decimal('total',8,2); $t->timestamps(); });
  Schema::create('detalles', function(Blueprint $t){ $t->id(); $t->foreignId('pedido_id')->constrained()->cascadeOnDelete(); $t->foreignId('producto_id')->constrained(); $t->unsignedInteger('cantidad'); $t->decimal('precio',8,2); });
  Schema::create('ajustes', function(Blueprint $t){ $t->string('clave')->primary(); $t->decimal('valor',8,2); });
 }
};
