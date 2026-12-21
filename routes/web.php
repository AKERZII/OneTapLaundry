<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\TipoPrendaController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\SocialiteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas (accesibles sin autenticación)
Route::get('/', [AdminLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminLoginController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.submit');

// Rutas de autenticación con Google
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('google', [SocialiteController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');
});

// Rutas protegidas (solo accesibles si el admin está logueado)
Route::middleware(['auth:admin'])->group(function () {

    // Dashboard
    Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');
    Route::get('/mapa', [InicioController::class, 'mapa'])->name('mapa');

    // Logout
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    // Desvincular cuenta de Google (opcional)
    Route::delete('/auth/google/unlink', [SocialiteController::class, 'unlinkGoogle'])
        ->name('auth.google.unlink');

    // CRUDs con parámetros personalizados
    Route::resource('clientes', ClienteController::class)->parameters([
        'clientes' => 'cliente'
    ]);

    Route::resource('productos', ProductoController::class)->parameters([
        'productos' => 'producto'
    ]);

    Route::resource('administradores', AdministradorController::class)
        ->parameters(['administradores' => 'administrador'])
        ->except(['destroy']);

    // Solo un administrador MASTER puede eliminar cuentas de administrador
    Route::delete('administradores/{administrador}', [AdministradorController::class, 'destroy'])
        ->middleware('rol:master')
        ->name('administradores.destroy');

    Route::resource('categorias', CategoriaController::class)->parameters([
        'categorias' => 'categoria'
    ]);

    Route::resource('colores', ColorController::class)->parameters([
        'colores' => 'color'
    ]);

    Route::resource('tipo-prendas', TipoPrendaController::class)->parameters([
        'tipo-prendas' => 'tipoPrenda'
    ]);
});
