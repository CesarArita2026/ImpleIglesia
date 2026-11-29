<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', fn () => redirect('/pastor'));
Route::post('/logout', fn () => redirect()->route('login'))->name('logout');

Route::view('/pastor', 'dashboard.pastor');
Route::view('/lider', 'dashboard.lider');
Route::view('/tesorero', 'dashboard.tesorero');
Route::view('/asistente', 'dashboard.asistente');
