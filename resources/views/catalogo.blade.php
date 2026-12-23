@extends('base')@section('c')
<div class="carrusel" id="car">@forelse(glob(public_path('carrusel/*.{jpg,jpeg,png,webp,gif}'), GLOB_BRACE) as $f)<img src="/carrusel/{{ rawurlencode(basename($f)) }}" alt="Promoción">@empty<h2 class="rojo" style="display:grid;place-items:center;margin:0;text-align:center">Regístrate y paga menos en agua, vinos y cervezas</h2>@endforelse</div>
<form><p><input name="q" value="{{ request('q') }}" placeholder="Buscar producto..."> <button>Buscar</button> {{ $productos->count() }} productos</p></form>
<div class="chips"><a class="btn {{ request('cat')?'':'rojo' }}" href="/">Todos {{ $categorias->sum('productos_count') }}</a>@foreach($categorias as $k)<a class="btn {{ request('cat')==$k->id?'rojo':'' }}" href="/?cat={{ $k->id }}">{{ $k->nombre }} {{ $k->productos_count }}</a>@endforeach</div>
<div class="rejilla">@foreach($productos as $p)<article class="prod">
@if($p->imagen)<img class="foto" src="/img/{{ $p->imagen }}" alt="{{ $p->nombre }}">@else<span class="foto">🍾</span>@endif
<div><h3>{{ $p->nombre }}</h3><p><b>Bs {{ $p->precio }}</b> · {{ $p->stock>5?'En stock':$p->stock.' uds' }}@if($p->categoria->rebaja>0)<br><small>Registrado: Bs {{ $p->categoria->rebaja }} menos</small>@endif</p>
<form class="aj" method="post" action="/carrito/{{ $p->id }}">@csrf<input type="hidden" name="cantidad" value="1"><button @disabled($p->stock<1)>+ Agregar</button>@if($p->imagen) <a class="btn" href="/img/{{ $p->imagen }}" target="_blank" aria-label="Ver foto">👁</a>@endif</form></div></article>@endforeach</div>
<p>Venta solo a mayores de 18 años.</p>
<details id="carro" @if($errors->any()) open @endif><summary>🛒 {{ array_sum($c) }} · Bs {{ $lista->count()?$total:0 }}</summary><div class="panel caja">
@forelse($lista as $p)<p>{{ $p->nombre }}<br>@foreach([-1=>'−',1=>'+'] as $n=>$s)<form class="aj" method="post" action="/carrito/{{ $p->id }}">@csrf<input type="hidden" name="cantidad" value="{{ $n }}"><button>{{ $s }}</button></form> @if($n<0) <b>{{ $c[$p->id] }}</b> @endif @endforeach
<form class="aj" method="post" action="/carrito/{{ $p->id }}">@csrf @method('DELETE')<button>Quitar</button></form> Bs {{ $p->precio*$c[$p->id] }}</p>@empty<p>Tu carrito está vacío.</p>@endforelse
@if($lista->count())<p>Productos: Bs {{ $sub }}<br>Rebaja: Bs {{ $rebaja }}<br>Envío: Bs {{ $envio }}<br><b>Total: Bs {{ $total }}</b></p>
<form class="pedir" method="post" action="/enviar">@csrf
<details id="dir-panel" style="margin:8px 0">
 <summary class="btn" style="display:inline-block">Dirección de entrega (opcional)</summary>
 <div style="margin-top:8px">
  <label style="margin-top:0">Dirección <input id="direccion" name="direccion" placeholder="Escribe tu dirección o usa tu ubicación" style="width:100%"></label>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin:6px 0">
   <button type="button" id="btn-ubicacion" class="btn">Esta es mi ubicación</button>
   <button type="button" id="btn-limpiar-ubi" class="btn">Sin ubicación</button>
  </div>
  <input type="hidden" id="lat" name="lat">
  <input type="hidden" id="lng" name="lng">
  <div id="mapa-kiki" style="height:190px;margin:8px 0;border-radius:10px;display:none"></div>
  <small id="estado-ubi" style="display:block;opacity:.85;margin-bottom:6px">Sin ubicación adjunta.</small>
 </div>
</details>
<label><input type="checkbox" name="mayor" required> Soy mayor de 18 años</label>
<button class="wa">Enviar pedido por WhatsApp</button>
</form>
@endif</div></details>
<script>
const carro = document.getElementById('carro');
const toast = document.getElementById('toast-kiki');
let toastTimer;

function mostrarAviso(msg){
 if(!toast) return;
 toast.textContent = msg;
 toast.classList.add('ver');
 clearTimeout(toastTimer);
 toastTimer = setTimeout(()=>toast.classList.remove('ver'), 1800);
}

function animarCarrito(){
 if(!carro) return;
 carro.classList.remove('animar');
 void carro.offsetWidth;
 carro.classList.add('animar');
}

document.addEventListener('click', (e)=>{
 if(carro && carro.open && !carro.contains(e.target)){
  carro.open = false;
 }
});

document.addEventListener('submit', async e=>{
 const f = e.target;
 if(!f.classList.contains('aj')) return;
 e.preventDefault();
 const fueAgregar = f.action.includes('/carrito/') && f.method.toUpperCase()==='POST' && !f.querySelector('input[name="_method"]');
 const r = await fetch(f.action, {method:'POST', body:new FormData(f)});
 if(!r.ok) return location.reload();
 const d = new DOMParser().parseFromString(await r.text(), 'text/html');
 const nuevo = d.getElementById('carro');
 if(nuevo && carro){
  const estabaAbierto = carro.open;
  carro.innerHTML = nuevo.innerHTML;
  carro.open = estabaAbierto;
 }
 animarCarrito();
 if(fueAgregar) mostrarAviso('Agregado al carrito');
if(window.initMapaKiki && carro.open) setTimeout(()=>window.initMapaKiki(), 120);
});

const k = document.getElementById('car');
if(k){setInterval(()=>{k.scrollTo({left:k.scrollLeft+k.clientWidth>=k.scrollWidth-5?0:k.scrollLeft+k.clientWidth,behavior:'smooth'})},4000)}
</script>
@if(config('services.google_maps.key'))
<script>
let mapaKiki, marcadorKiki, geocoderKiki, mapaListo = false, botonesListos = false;

function refrescarMapaKiki(){
 const cont = document.getElementById('mapa-kiki');
 const panel = document.getElementById('dir-panel');
 if(!cont || !window.google || !google.maps) return;
 if(panel && !panel.open) return;

 cont.style.display = 'block';
 if(!mapaListo){
  const centro = { lat: -17.7833, lng: -63.1821 };
  mapaKiki = new google.maps.Map(cont, { center: centro, zoom: 14 });
  marcadorKiki = new google.maps.Marker({ position: centro, map: mapaKiki, draggable: true });
  geocoderKiki = new google.maps.Geocoder();
  mapaListo = true;

  const guardarPin = (pos)=>{
   document.getElementById('lat').value = pos.lat.toFixed(7);
   document.getElementById('lng').value = pos.lng.toFixed(7);
   geocoderKiki?.geocode({ location: pos }, (res, status)=>{
    const dir = document.getElementById('direccion');
    if(status === 'OK' && res[0] && dir) dir.value = res[0].formatted_address;
   });
  };

  marcadorKiki.addListener('dragend', (e)=>guardarPin({ lat: e.latLng.lat(), lng: e.latLng.lng() }));
  mapaKiki.addListener('click', (e)=>{
   marcadorKiki.setPosition(e.latLng);
   guardarPin({ lat: e.latLng.lat(), lng: e.latLng.lng() });
  });
 }

 const latVal = parseFloat(document.getElementById('lat')?.value);
 const lngVal = parseFloat(document.getElementById('lng')?.value);
 setTimeout(()=>{
  google.maps.event.trigger(mapaKiki, 'resize');
  if(!Number.isNaN(latVal) && !Number.isNaN(lngVal)){
   const pos = { lat: latVal, lng: lngVal };
   mapaKiki.setCenter(pos);
   marcadorKiki.setPosition(pos);
  }
 }, 80);
}

function enlazarBotonesMapa(){
 const dirPanel = document.getElementById('dir-panel');
 if(dirPanel && !dirPanel.dataset.mapaToggle){
  dirPanel.dataset.mapaToggle = '1';
  dirPanel.addEventListener('toggle', ()=>{
   if(dirPanel.open) refrescarMapaKiki();
  });
 }

 if(botonesListos) return;
 botonesListos = true;

 const btn = document.getElementById('btn-ubicacion');
 const btnLimpiar = document.getElementById('btn-limpiar-ubi');
 const estado = document.getElementById('estado-ubi');

 btnLimpiar?.addEventListener('click', ()=>{
  document.getElementById('lat').value = '';
  document.getElementById('lng').value = '';
  document.getElementById('direccion').value = '';
  if(estado) estado.textContent = 'Sin ubicación adjunta.';
 });

 btn?.addEventListener('click', ()=>{
  if(!navigator.geolocation){
   if(estado) estado.textContent = 'Tu navegador no soporta GPS.';
   return;
  }
  if(estado) estado.textContent = 'Obteniendo ubicación...';
  navigator.geolocation.getCurrentPosition(
   (p)=>{
    const pos = { lat: p.coords.latitude, lng: p.coords.longitude };
    document.getElementById('lat').value = pos.lat.toFixed(7);
    document.getElementById('lng').value = pos.lng.toFixed(7);
    refrescarMapaKiki();
    geocoderKiki?.geocode({ location: pos }, (res, status)=>{
     const dir = document.getElementById('direccion');
     if(status === 'OK' && res[0] && dir && !dir.value.trim()){
      dir.value = res[0].formatted_address;
     }
    });
    if(estado) estado.textContent = `Ubicación lista (${pos.lat.toFixed(5)}, ${pos.lng.toFixed(5)})`;
   },
   ()=>{
    if(estado) estado.textContent = 'No se pudo obtener GPS. Puedes escribir tu dirección o enviarlo así.';
   }
  );
 });
}

window.initMapaKiki = function(){
 enlazarBotonesMapa();
 refrescarMapaKiki();
};
</script>
<script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&loading=async&callback=initMapaKiki"></script>
@endif


@endsection
