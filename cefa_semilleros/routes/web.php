<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SemilleroController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\IntegranteController;
use Illuminate\Support\Facades\Auth;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Rutas para Directora
    Route::middleware(['role:directora'])->group(function () {
        Route::resource('semilleros', SemilleroController::class)->except(['show']);
        Route::get('reportes', [HomeController::class, 'reportes'])->name('reportes');
    });
    
    // Rutas para Directores de Grupo
    Route::middleware(['role:director_grupo'])->group(function () {
        Route::get('mis-semilleros', [SemilleroController::class, 'misSemilleros'])->name('semilleros.mios');
        Route::resource('proyectos', ProyectoController::class)->except(['index', 'show']);
        Route::post('proyectos/{proyecto}/avanzar-fase', [ProyectoController::class, 'avanzarFase'])->name('proyectos.avanzar-fase');
        
        // Integrantes de semilleros que dirige
        Route::prefix('semilleros/{semillero}')->middleware('can:view,semillero')->group(function () {
            Route::resource('integrantes', IntegranteController::class)->names([
                'index' => 'semilleros.integrantes.index',
                'create' => 'semilleros.integrantes.create',
                'store' => 'semilleros.integrantes.store',
                'show' => 'semilleros.integrantes.show',
                'edit' => 'semilleros.integrantes.edit',
                'update' => 'semilleros.integrantes.update',
                'destroy' => 'semilleros.integrantes.destroy'
            ]);
        });
    });
    
    // Rutas para Aprendices
    Route::middleware(['role:aprendiz'])->group(function () {
        Route::get('mi-semillero', [SemilleroController::class, 'miSemillero'])->name('semilleros.mio');
        Route::get('mis-proyectos', [ProyectoController::class, 'misProyectos'])->name('proyectos.mios');
    });
    
    // Rutas de Eventos (accesibles para directora y directores de grupo para crear/editar/eliminar)
    Route::middleware(['role:directora,director_grupo'])->group(function () {
        Route::resource('eventos', EventoController::class)->except(['index', 'show']);
    });
    
    // Ruta del calendario (accesible para todos los roles autenticados)
    Route::get('eventos/calendar', [EventoController::class, 'calendar'])->name('eventos.calendar');
    
    // Rutas de consulta (accesibles para todos los roles autenticados)
    Route::get('semilleros', [SemilleroController::class, 'index'])->name('semilleros.index');
    Route::get('semilleros/{semillero}', [SemilleroController::class, 'show'])->name('semilleros.show')
        ->middleware('can:view,semillero');
    
    Route::get('proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
    Route::get('proyectos/{proyecto}', [ProyectoController::class, 'show'])->name('proyectos.show')
        ->middleware('can:view,proyecto');
    
    // Rutas de visualización de eventos (accesibles para todos los roles autenticados)
    Route::get('eventos', [EventoController::class, 'index'])->name('eventos.index');
    Route::get('eventos/{evento}', [EventoController::class, 'show'])->name('eventos.show');
});