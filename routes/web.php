<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimuladorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SimuladorController::class, 'index'])->name('simulador.index');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SimuladorController::class, 'index'])->name('dashboard');
    Route::post('/api/guardar-proyecto', [SimuladorController::class, 'guardarProyecto'])->name('simulador.guardar');
    Route::get('/api/proyectos', [SimuladorController::class, 'listarProyectos'])->name('simulador.proyectos.index');
    Route::get('/api/proyectos/papelera', [SimuladorController::class, 'listarPapelera'])->name('simulador.proyectos.papelera');
    Route::get('/api/proyectos/{proyecto}', [SimuladorController::class, 'mostrarProyecto'])->whereNumber('proyecto')->name('simulador.proyectos.show');
    Route::delete('/api/proyectos/{proyecto}', [SimuladorController::class, 'eliminarProyecto'])->whereNumber('proyecto')->name('simulador.proyectos.destroy');
    Route::post('/api/proyectos/{proyecto}/restaurar', [SimuladorController::class, 'restaurarProyecto'])->whereNumber('proyecto')->name('simulador.proyectos.restore');
    Route::delete('/api/proyectos/{proyecto}/definitivo', [SimuladorController::class, 'eliminarDefinitivamente'])->whereNumber('proyecto')->name('simulador.proyectos.force-destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile', [ProfileController::class, 'actualizarDesdeModal'])
        ->middleware('throttle:6,1')
        ->name('profile.update-json');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
