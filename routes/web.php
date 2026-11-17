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

// ---------- Administrador ----------
Route::middleware(['auth', 'rol:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\PanelController::class, 'dashboard'])->name('dashboard');
    Route::get('/organizaciones', [Admin\OrganizacionController::class, 'index'])->name('organizaciones');
    Route::patch('/organizaciones/{organizacion}', [Admin\OrganizacionController::class, 'validar'])->name('organizaciones.validar');
    Route::get('/habilidades', [Admin\HabilidadController::class, 'index'])->name('habilidades');
    Route::post('/habilidades', [Admin\HabilidadController::class, 'store'])->name('habilidades.guardar');
    Route::delete('/habilidades/{habilidad}', [Admin\HabilidadController::class, 'destroy'])->name('habilidades.eliminar');
});

// ---------- Organización ----------
Route::middleware(['auth', 'rol:organizacion'])->prefix('organizacion')->name('organizacion.')->group(function () {
    Route::get('/', [Organizacion\PanelController::class, 'dashboard'])->name('dashboard');
    Route::get('/convocatorias', [Organizacion\ConvocatoriaController::class, 'index'])->name('convocatorias');
    Route::get('/convocatorias/nueva', [Organizacion\ConvocatoriaController::class, 'create'])->name('convocatorias.crear');
    Route::post('/convocatorias/nueva', [Organizacion\ConvocatoriaController::class, 'store'])->name('convocatorias.guardar');
    Route::get('/convocatorias/{convocatoria}/editar', [Organizacion\ConvocatoriaController::class, 'edit'])->name('convocatorias.editar');
    Route::put('/convocatorias/{convocatoria}', [Organizacion\ConvocatoriaController::class, 'update'])->name('convocatorias.actualizar');
    Route::patch('/convocatorias/{convocatoria}/cerrar', [Organizacion\ConvocatoriaController::class, 'cerrar'])->name('convocatorias.cerrar');
});

// ---------- Coordinador ----------
Route::middleware(['auth', 'rol:coordinador'])->prefix('coordinador')->name('coordinador.')->group(function () {
    Route::get('/', [Coordinador\PanelController::class, 'dashboard'])->name('dashboard');
    Route::get('/postulaciones', [Coordinador\PostulacionController::class, 'index'])->name('postulaciones');
    Route::patch('/postulaciones/{postulacion}', [Coordinador\PostulacionController::class, 'evaluar'])->name('postulaciones.evaluar');
    Route::get('/asistencia', [Coordinador\AsistenciaController::class, 'index'])->name('asistencia');
    Route::get('/asistencia/{convocatoria}', [Coordinador\AsistenciaController::class, 'show'])->name('asistencia.ver');
    Route::post('/asistencia/{convocatoria}', [Coordinador\AsistenciaController::class, 'store'])->name('asistencia.guardar');
});

// ---------- Voluntario ----------
Route::middleware(['auth', 'rol:voluntario'])->prefix('voluntario')->name('voluntario.')->group(function () {
    Route::get('/', [Voluntario\PanelController::class, 'dashboard'])->name('dashboard');
    Route::get('/convocatorias', [Voluntario\ConvocatoriaController::class, 'index'])->name('convocatorias');
    Route::get('/convocatorias/{convocatoria}', [Voluntario\ConvocatoriaController::class, 'show'])->name('convocatorias.show');
    Route::get('/postulaciones', [Voluntario\PostulacionController::class, 'index'])->name('postulaciones');
    Route::post('/convocatorias/{convocatoria}/postular', [Voluntario\PostulacionController::class, 'store'])->name('postulaciones.guardar');
    Route::delete('/postulaciones/{postulacion}', [Voluntario\PostulacionController::class, 'destroy'])->name('postulaciones.retirar');
    Route::get('/constancias', [Voluntario\ConstanciaController::class, 'index'])->name('constancias');
    Route::get('/constancias/{postulacion}', [Voluntario\ConstanciaController::class, 'show'])->name('constancias.ver');
    Route::get('/perfil', [Voluntario\PerfilController::class, 'edit'])->name('perfil');
    Route::post('/perfil', [Voluntario\PerfilController::class, 'update'])->name('perfil.guardar');
});
