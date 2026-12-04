<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\MateriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('calificaciones', CalificacionController::class)
        ->except(['show'])
        ->parameters(['calificaciones' => 'calificacion']);

    Route::resource('tareas', TareaController::class)
        ->except(['show'])
        ->parameters(['tareas' => 'tarea']);

    Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::get('/asistencias/nueva', [AsistenciaController::class, 'create'])->name('asistencias.create');
    Route::post('/asistencias/cargar', [AsistenciaController::class, 'cargarEstudiantes'])->name('asistencias.cargar');
    Route::post('/asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
    Route::delete('/asistencias/{asistencia}', [AsistenciaController::class, 'destroy'])->name('asistencias.destroy');

    Route::post('/tareas/{tarea}/entrega', [EntregaController::class, 'store'])->name('entregas.store');
    Route::delete('/tareas/{tarea}/entrega', [EntregaController::class, 'destroy'])->name('entregas.destroy');
    Route::post('/tareas/{tarea}/nota/{estudiante}', [EntregaController::class, 'calificar'])->name('entregas.calificar');

    Route::get('/horario', [HorarioController::class, 'index'])->name('horario.index');

    Route::resource('usuarios', UsuarioController::class)
        ->except(['show'])
        ->parameters(['usuarios' => 'usuario']);

    Route::get('/inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
    Route::post('/inscripciones', [InscripcionController::class, 'store'])->name('inscripciones.store');
    Route::delete('/inscripciones', [InscripcionController::class, 'destroy'])->name('inscripciones.destroy');

    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    Route::get('/materias', [MateriaController::class, 'index'])->name('materias.index');
    Route::post('/materias', [MateriaController::class, 'store'])->name('materias.store');
    Route::post('/materias/{materia}/cerrar', [MateriaController::class, 'cerrar'])->name('materias.cerrar');
    Route::post('/materias/{materia}/reabrir', [MateriaController::class, 'reabrir'])->name('materias.reabrir');
});