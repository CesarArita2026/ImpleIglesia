<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/login', [LoginController::class, 'mostrar'])->name('login');
Route::post('/login', [LoginController::class, 'entrar']);
Route::post('/logout', [LoginController::class, 'salir'])->name('logout');

Route::post('/contrasena', [LoginController::class, 'cambiarContrasena'])
    ->middleware('rol:pastor,tesorero,asistente')
    ->name('contrasena');

Route::get('/pastor', [PanelController::class, 'pastor'])->middleware('rol:pastor')->name('pastor');
Route::get('/tesorero', [PanelController::class, 'tesorero'])->middleware('rol:tesorero')->name('tesorero');
Route::get('/asistente', [PanelController::class, 'asistente'])->middleware('rol:asistente')->name('asistente');

Route::post('/reporte/{x}', 'App\\Http\\Controllers\\EstadoCuentaController@reporte')->middleware('rol:pastor');
Route::post('/inventarios/{x}/sumar', 'App\\Http\\Controllers\\InventarioController@sumar')->middleware('rol:asistente');

Route::resource('/pastores', 'App\\Http\\Controllers\\PastorController')->middleware('rol:pastor');
Route::get('/pastores/eliminar/{x}', 'App\\Http\\Controllers\\PastorController@verEliminar')->middleware('rol:pastor');
Route::resource('/lideres', 'App\\Http\\Controllers\\LiderController')->middleware('rol:pastor,asistente');
Route::get('/lideres/eliminar/{x}', 'App\\Http\\Controllers\\LiderController@verEliminar')->middleware('rol:pastor,asistente');
Route::resource('/tesoreros', 'App\\Http\\Controllers\\TesoreroController')->middleware('rol:pastor');
Route::get('/tesoreros/eliminar/{x}', 'App\\Http\\Controllers\\TesoreroController@verEliminar')->middleware('rol:pastor');
Route::resource('/asistentes', 'App\\Http\\Controllers\\AsistenteController')->middleware('rol:pastor');
Route::get('/asistentes/eliminar/{x}', 'App\\Http\\Controllers\\AsistenteController@verEliminar')->middleware('rol:pastor');
Route::resource('/familias', 'App\\Http\\Controllers\\RegistroFamiliaController')->middleware('rol:asistente');
Route::get('/familias/eliminar/{x}', 'App\\Http\\Controllers\\RegistroFamiliaController@verEliminar')->middleware('rol:asistente');
Route::resource('/asistencias', 'App\\Http\\Controllers\\AsistenciaLiderController')->middleware('rol:asistente');
Route::get('/asistencias/eliminar/{x}', 'App\\Http\\Controllers\\AsistenciaLiderController@verEliminar')->middleware('rol:asistente');
Route::resource('/aportes', 'App\\Http\\Controllers\\AporteController')->middleware('rol:tesorero');
Route::get('/aportes/eliminar/{x}', 'App\\Http\\Controllers\\AporteController@verEliminar')->middleware('rol:tesorero');
Route::resource('/billetes', 'App\\Http\\Controllers\\BilleteController')->middleware('rol:tesorero');
Route::get('/billetes/eliminar/{x}', 'App\\Http\\Controllers\\BilleteController@verEliminar')->middleware('rol:tesorero');
Route::resource('/estadocuentas', 'App\\Http\\Controllers\\EstadoCuentaController')->middleware('rol:pastor,tesorero');
Route::get('/estadocuentas/eliminar/{x}', 'App\\Http\\Controllers\\EstadoCuentaController@verEliminar')->middleware('rol:pastor,tesorero');
Route::resource('/inventarios', 'App\\Http\\Controllers\\InventarioController')->middleware('rol:asistente');
Route::get('/inventarios/eliminar/{x}', 'App\\Http\\Controllers\\InventarioController@verEliminar')->middleware('rol:asistente');
Route::resource('/utensilios', 'App\\Http\\Controllers\\UtensilioController')->middleware('rol:asistente');
Route::get('/utensilios/eliminar/{x}', 'App\\Http\\Controllers\\UtensilioController@verEliminar')->middleware('rol:asistente');
Route::resource('/tipobilletes', 'App\\Http\\Controllers\\TipoBilleteController')->middleware('rol:tesorero');
Route::get('/tipobilletes/eliminar/{x}', 'App\\Http\\Controllers\\TipoBilleteController@verEliminar')->middleware('rol:tesorero');
