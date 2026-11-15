<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\Coordinador;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Organizacion;
use App\Http\Controllers\Voluntario;
use Illuminate\Support\Facades\Route;

// ---------- Públicas ----------
Route::get('/', [InicioController::class, 'index'])->name('inicio');

// ---------- Solo invitados (si ya inició sesión, lo redirige) ----------
Route::middleware('guest')->group(function () {
    Route::get('/registro', [RegistroController::class, 'create'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// ---------- Solo usuarios autenticados ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ---------- Voluntario ----------
Route::middleware(['auth', 'rol:voluntario'])->prefix('voluntario')->name('voluntario.')->group(function () {
    Route::get('/', [Voluntario\PanelController::class, 'dashboard'])->name('dashboard');
    Route::get('/convocatorias', [Voluntario\PanelController::class, 'convocatorias'])->name('convocatorias');
    Route::get('/perfil', [Voluntario\PanelController::class, 'perfil'])->name('perfil');
    Route::post('/perfil', [Voluntario\PanelController::class, 'guardarPerfil'])->name('perfil.guardar');
});
