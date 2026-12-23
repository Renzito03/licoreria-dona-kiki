<?php
use App\Http\Controllers\{TiendaController as T, AdminController as A}; use Illuminate\Support\Facades\Route;
Route::get('/',[T::class,'inicio']);
Route::view('/registro','acceso',['nuevo'=>true]); Route::post('/registro',[T::class,'registrar']);
Route::view('/ingresar','acceso',['nuevo'=>false])->name('login'); Route::post('/ingresar',[T::class,'ingresar']);
Route::post('/carrito/{producto}',[T::class,'agregar']); Route::delete('/carrito/{id}',[T::class,'quitar']); Route::post('/enviar',[T::class,'enviar']);
Route::middleware('auth')->group(function(){
 Route::post('/salir',[T::class,'salir']);
 Route::get('/admin',[A::class,'index']); Route::post('/admin/producto',[A::class,'crear']); Route::put('/admin/producto/{producto}',[A::class,'editar']);
 Route::delete('/admin/producto/{producto}',[A::class,'borrar']); Route::post('/admin/categoria',[A::class,'categoria']); Route::put('/admin/ajustes',[A::class,'ajustes']);
});
