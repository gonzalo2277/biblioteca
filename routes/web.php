<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes([
    'register' => false,  // sin registro público
    'reset'    => false,  // sin recuperación de contraseña
    'verify'   => false,  // sin verificación de correo
]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
