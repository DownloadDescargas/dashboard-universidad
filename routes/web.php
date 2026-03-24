<?php

use App\Http\Controllers\EstadisticasController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EscolarController;
use Illuminate\Support\Facades\Route;

// Redirección inicial
Route::get('/', function () {
    return redirect('/login');
});

// RUTAS PROTEGIDAS (Solo usuarios logueados)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // --- SECCIÓN: EXAMEN ADMISIÓN (Dashboard) ---
    Route::get('/dashboard', [EstadisticasController::class, 'index'])->name('dashboard');
    Route::get('/descargar-plantilla', [EstadisticasController::class, 'descargarPlantilla'])->name('descargar.plantilla');
    Route::post('/subir-datos', [EstadisticasController::class, 'subirDatos'])->name('subir.datos');

    // --- SECCIÓN: MATRÍCULA (La que te daba 404) ---
    Route::get('/matricula', [MatriculaController::class, 'index'])->name('matricula.index');
    Route::post('/matricula/subir', [MatriculaController::class, 'subirDatos'])->name('matricula.subir');
    Route::get('/matricula/descargar', [MatriculaController::class, 'descargarPlantilla'])->name('matricula.descargar');

    // --- SECCIÓN: ESCOLAR ---
    Route::get('/escolar', function () {
        return view('escolar');
    })->name('escolar');

    // --- SECCIÓN: CONTROL ESCOLAR ---
    Route::get('/escolar', [EscolarController::class, 'index'])->name('escolar.index');
    Route::post('/escolar/subir', [EscolarController::class, 'subirDatos'])->name('escolar.subir');
    Route::get('/escolar/descargar', [EscolarController::class, 'descargarPlantilla'])->name('escolar.descargar');

    // --- PERFIL DE USUARIO ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';