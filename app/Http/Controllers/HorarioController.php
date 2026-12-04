<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Support\Facades\Auth;

class HorarioController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        // El docente solo ve el horario de sus materias
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->whereNotNull('dia')
            ->when($usuario->rol === 'docente', function($q) use ($usuario) {
                $q->where('id_docente', $usuario->id_usuario);
            })
            ->get();

        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

        $horas = [];
        foreach ($materias as $m) {
            $bloque = \Carbon\Carbon::parse($m->hora_inicio)->format('H:i') . ' - ' . \Carbon\Carbon::parse($m->hora_fin)->format('H:i');
            $horas[$bloque] = true;
        }
        $horas = array_keys($horas);
        sort($horas);

        $grid = [];
        foreach ($horas as $hora) {
            foreach ($dias as $dia) {
                $grid[$hora][$dia] = null;
            }
        }

        foreach ($materias as $m) {
            $bloque = \Carbon\Carbon::parse($m->hora_inicio)->format('H:i') . ' - ' . \Carbon\Carbon::parse($m->hora_fin)->format('H:i');
            $grid[$bloque][$m->dia] = $m;
        }

        return view('horario.index', compact('grid', 'dias', 'horas', 'usuario'));
    }
}