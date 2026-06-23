<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Asistencia;
use App\Models\Tarea;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        if ($usuario->rol === 'estudiante') {
            $stats = [
                'total_calificaciones' => Calificacion::where('id_estudiante', $usuario->id_usuario)->count(),
                'total_tareas'         => Tarea::whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })->count(),
                'total_asistencias'    => Asistencia::where('id_estudiante', $usuario->id_usuario)->count(),
                'total_usuarios'       => User::where('id_institucion', $usuario->id_institucion)->count(),
            ];
        } else {
            $stats = [
                'total_calificaciones' => Calificacion::whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })->count(),
                'total_tareas' => Tarea::whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })->count(),
                'total_asistencias' => Asistencia::whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })->count(),
                'total_usuarios' => User::where('id_institucion', $usuario->id_institucion)->count(),
            ];
        }

        return view('dashboard', compact('usuario', 'stats'));
    }
}