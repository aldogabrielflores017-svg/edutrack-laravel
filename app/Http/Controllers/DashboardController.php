<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Asistencia;
use App\Models\Materia;
use App\Models\Tarea;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        // El docente cuenta solo sus materias; los demás, las de su institución
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->when($usuario->rol === 'docente', function($q) use ($usuario) {
                $q->where('id_docente', $usuario->id_usuario);
            })
            ->pluck('id_materia');

        $calificaciones = Calificacion::whereIn('id_materia', $materias);
        $asistencias = Asistencia::whereIn('id_materia', $materias);

        // El estudiante cuenta solo sus notas y asistencias
        if ($usuario->rol === 'estudiante') {
            $calificaciones->where('id_estudiante', $usuario->id_usuario);
            $asistencias->where('id_estudiante', $usuario->id_usuario);
        }

        $stats = [
            'total_calificaciones' => $calificaciones->count(),
            'total_tareas'         => Tarea::whereIn('id_materia', $materias)->count(),
            'total_asistencias'    => $asistencias->count(),
            'total_usuarios'       => User::where('id_institucion', $usuario->id_institucion)->count(),
        ];

        return view('dashboard', compact('usuario', 'stats'));
    }
}