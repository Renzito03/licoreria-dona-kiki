@extends('base')@section('c')
<h1>Pedido {{ $pedido->id }} registrado</h1><p>Total: Bs {{ $pedido->total }}. Estado: {{ $pedido->estado }}. Entrega en {{ $pedido->direccion }}.</p>
@if($enlace)<p><a href="{{ $enlace }}" target="_blank">Pagar por WhatsApp</a></p>@endif
@endsection
