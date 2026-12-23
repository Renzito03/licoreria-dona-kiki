@extends('base')@section('c')
<h1>{{ $nuevo?'Crear cuenta':'Ingresar' }}</h1><form method="post">@csrf
@if($nuevo)<label>Nombre <input name="name" value="{{ old('name') }}" required></label>@endif
<label>Correo <input type="email" name="email" value="{{ old('email') }}" required></label><label>Contraseña <input type="password" name="password" required></label>
@if($nuevo)<label><input type="checkbox" name="mayor" required> Declaro que soy mayor de 18 años</label>@endif
<button>{{ $nuevo?'Crear cuenta':'Ingresar' }}</button></form>
@endsection
