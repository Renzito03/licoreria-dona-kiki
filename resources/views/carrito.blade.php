@extends('base')@section('c')
<h1>Tu carrito</h1>@forelse($lista as $p)<div class="caja">{{ $c[$p->id] }} x {{ $p->nombre }}: Bs {{ $p->precio*$c[$p->id] }}<form method="post" action="/carrito/{{ $p->id }}">@csrf @method('DELETE')<button>Quitar</button></form></div>
@empty<p>Está vacío. <a href="/">Ver catálogo</a></p>@endforelse
@if($lista->count())<p>Productos: Bs {{ $sub }}<br>Descuento: {{ $desc }}%<br>Envío: Bs {{ $envio }}<br><b>Total: Bs {{ $total }}</b></p>
@auth<form method="post" action="/pagar" class="caja">@csrf<label>Dirección de entrega <input name="direccion" value="{{ old('direccion') }}" required></label><label>Celular <input name="telefono" value="{{ old('telefono') }}" required></label>
<label>Forma de pago <select name="metodo"><option value="whatsapp">WhatsApp 69000097</option><option value="tarjeta">Tarjeta (simulada)</option></select></label>
<label>Número de tarjeta de prueba, 16 dígitos <input name="tarjeta" placeholder="1111222233334444" autocomplete="off"></label><button>Confirmar pedido</button></form>
@else<p><a href="/ingresar">Ingresa</a> o <a href="/registro">regístrate</a> para comprar.</p>@endauth @endif
@endsection
