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

        $stats = [
            'total_usuarios'       => User::count(),
            'total_calificaciones' => Calificacion::count(),
            'total_asistencias'    => Asistencia::count(),
            'total_tareas'         => Tarea::count(),
        ];

        return view('dashboard', compact('usuario', 'stats'));
    }
}