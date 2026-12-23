@extends('base')@section('c')
<h1>Administrar</h1><form method="post" action="/admin/ajustes" class="caja">@csrf @method('PUT')Envío Bs <input name="envio" value="{{ \App\Models\Ajuste::valor('envio') }}"> <button>Guardar</button></form>
@foreach($categorias->push(new \App\Models\Categoria) as $k)<form method="post" action="/admin/categoria">@csrf <input name="nombre" value="{{ $k->nombre }}" placeholder="Nueva categoría" @readonly($k->id)> Rebaja Bs <input name="rebaja" value="{{ $k->rebaja??0 }}" size="4"> <button>Guardar</button></form>@endforeach
@php($categorias->pop())
@foreach($productos->push(new \App\Models\Producto) as $p)<div class="caja"><form method="post" action="/admin/producto{{ $p->id?'/'.$p->id:'' }}" enctype="multipart/form-data">@csrf @if($p->id) @method('PUT') @endif
<select name="categoria_id">@foreach($categorias as $c)<option value="{{ $c->id }}" @selected($c->id==$p->categoria_id)>{{ $c->nombre }}</option>@endforeach</select>
<input name="nombre" value="{{ $p->nombre }}" placeholder="Nombre" required> <input name="precio" value="{{ $p->precio }}" placeholder="Precio" required> <input name="stock" value="{{ $p->stock }}" placeholder="Stock" required> <input type="file" name="imagen" accept=".jpg,.jpeg,.png,.webp"> <button>{{ $p->id?'Guardar':'Crear producto' }}</button></form>
@if($p->id)<form method="post" action="/admin/producto/{{ $p->id }}" onsubmit="return confirm('¿Eliminar este producto?')">@csrf @method('DELETE')<button>Eliminar</button></form>@endif</div>@endforeach
<h2>Pedidos</h2>@foreach($pedidos as $o)<p>{{ $o->id }}: Bs {{ $o->total }}, {{ $o->estado }}, {{ $o->direccion }}</p>@endforeach
@endsection
