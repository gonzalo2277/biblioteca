<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Pública
Route::get('/', [MainController::class, 'index'])->name('index');

// Login / logout (sin registro, reset ni verificación)
Auth::routes([
    'register' => false,
    'reset'    => false,
    'verify'   => false,
]);

// Usuario autenticado
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Solo administrador
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::resource('autor', AutorController::class)
        ->only(['index', 'create', 'store']);

    Route::resource('libro', LibroController::class)
        ->only(['index', 'create', 'store']);
});