<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\PuestoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NominaController;
use App\Http\Controllers\ConfiguracionController;
// Redirigir a dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});



Route::middleware(['auth','role:Administrador'])->group(function () {
    Route::get('configuracion/jornada', [App\Http\Controllers\ConfiguracionController::class, 'edit'])
        ->name('configuracion.jornada');
    Route::post('configuracion/jornada', [App\Http\Controllers\ConfiguracionController::class, 'update'])
        ->name('configuracion.jornada.update');
});

// Rutas protegidas por autenticación y rol Administrador
Route::middleware(['auth','role:Administrador'])->group(function () {

    // Nóminas
    Route::get('nominas', [NominaController::class, 'index'])->name('nominas.index');
    Route::post('nominas/generar', [NominaController::class, 'generar'])->name('nominas.generar');

    // PDF de nómina individual (POST desde formulario)
    Route::post('nominas/exportar-pdf', [NominaController::class, 'exportarPDF'])->name('nominas.exportar_pdf');

    // Usuarios
    Route::resource('usuarios', UserController::class);

    // Asignar puesto a usuario
    Route::get('usuarios/asignar-puesto/{usuario}', [UserController::class, 'asignarPuesto'])->name('usuarios.asignar_puesto');
    Route::post('usuarios/asignar-puesto', [UserController::class, 'asignarPuestoStore'])->name('usuarios.asignar_puesto_store');

    // Puestos
    Route::resource('puestos', PuestoController::class);
});

// Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Asistencias
Route::middleware(['auth'])->group(function () {
    Route::get('asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::post('asistencias/registrar', [AsistenciaController::class, 'registrar'])->name('asistencias.registrar');
});

require __DIR__.'/auth.php';
