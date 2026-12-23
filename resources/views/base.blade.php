<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Licorería Doña Kiki</title>



<style>*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,sans-serif;background:#0f0d11;color:#fff}a{color:#fff}nav{background:#b3121f;padding:12px 5%;display:flex;flex-wrap:wrap;gap:14px;align-items:center}nav .m{margin-right:auto;font:700 1.5rem Georgia,serif;text-decoration:none;display:flex;gap:10px;align-items:center}nav img{height:44px}main{max-width:1280px;margin:auto;padding:16px 16px 100px}
input,select,button,.btn{font:inherit;padding:8px 12px;border:1px solid #6b2a31;border-radius:10px;background:#1b181d;color:#fff;max-width:100%}button{cursor:pointer}.rojo{background:#b3121f}label{display:block;margin:8px 0}.aviso{background:#fff;color:#b3121f;padding:10px;border-radius:8px}.caja{border:1px solid #6b2a31;border-radius:12px;padding:12px;margin:10px 0}
.carrusel{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;border-radius:14px}.carrusel>*{flex:0 0 100%;scroll-snap-align:start;width:100%;height:320px;object-fit:cover}
.chips{display:flex;gap:8px;overflow-x:auto;padding:12px 0}.chips a{white-space:nowrap;text-decoration:none}
.rejilla{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px}.prod{background:#1b181d;border-radius:14px;overflow:hidden;display:flex;flex-direction:column}.foto{height:200px;width:100%;object-fit:contain;background:#fff;display:grid;place-items:center;font-size:4rem}.prod div{padding:12px}.prod h3{font:700 1rem Georgia,serif;margin:0;min-height:3em}
#carro{position:fixed;right:18px;bottom:18px;z-index:5}#carro>summary{list-style:none;background:#b3121f;border:2px solid #fff;border-radius:40px;padding:14px 20px;cursor:pointer;float:right}#carro .panel{position:absolute;right:0;bottom:70px;width:min(360px,calc(100vw - 36px));max-height:70vh;overflow:auto;background:#1b181d}#carro form{display:inline}#carro form.pedir{display:block}.wa{background:#1faf54;text-decoration:none}

@keyframes popCarro{0%{transform:scale(1)}40%{transform:scale(1.12)}100%{transform:scale(1)}}
#carro.animar>summary{animation:popCarro .35s ease}
.toast-kiki{position:fixed;left:50%;bottom:86px;transform:translateX(-50%) translateY(16px);background:#1faf54;color:#fff;padding:10px 16px;border-radius:999px;font-weight:600;opacity:0;pointer-events:none;transition:.25s;z-index:20;white-space:nowrap}
.toast-kiki.ver{opacity:1;transform:translateX(-50%) translateY(0)}
@media (max-width:640px){
 nav{padding:10px 4%}
 nav .m{font-size:1.15rem}
 .carrusel>*{height:200px}
 .rejilla{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
 .foto{height:140px}
 #carro{right:12px;bottom:12px}
 #carro>summary{padding:12px 16px}
 #carro .panel{width:calc(100vw - 24px);bottom:62px;max-height:72vh}
}

</style>
<nav><a class="m" href="/">@if(file_exists(public_path('img/logo.png')))<img src="/img/logo.png" alt="">@endif Licorería Doña Kiki</a>
<a class="btn wa" href="https://wa.me/59169000097" target="_blank">WhatsApp 69000097</a>
@auth @if(auth()->user()->rol==='admin')<a href="/admin">Administrar</a>@endif <form method="post" action="/salir">@csrf<button>Salir</button></form>
@else <a href="/ingresar">Ingresar</a><a href="/registro">Quiero rebaja</a> @endauth</nav>
<main>@if(session('ok'))<p class="aviso">{{ session('ok') }}</p>@endif @foreach($errors->all() as $e)<p class="aviso">{{ $e }}</p>@endforeach @yield('c')

<div id="toast-kiki" class="toast-kiki" role="status" aria-live="polite"></div>


</main></html>
