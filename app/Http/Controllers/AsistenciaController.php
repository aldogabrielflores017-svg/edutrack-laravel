<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Materia;
use App\Models\User;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();

        if ($usuario->rol === 'estudiante') {
            $asistencias = Asistencia::with('materia')
                ->where('id_estudiante', $usuario->id_usuario)
                ->orderBy('fecha', 'desc')
                ->get();
        } else {
            $asistencias = Asistencia::with(['estudiante', 'materia'])
                ->whereHas('materia', function ($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })
                ->orderBy('fecha', 'desc')
                ->get();
        }

        return view('asistencias.index', compact('asistencias'));
    }

    public function create()
    {
        $usuario = auth()->user();
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->get();
        return view('asistencias.create', compact('materias'));
    }

    public function cargarEstudiantes(Request $request)
    {
        $request->validate([
            'id_materia' => 'required|exists:materias,id_materia',
            'fecha' => 'required|date',
        ]);

        $usuario = auth()->user();

        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();

        $materia = Materia::find($request->id_materia);

        return view('asistencias.marcar', [
            'estudiantes' => $estudiantes,
            'materia' => $materia,
            'fecha' => $request->fecha,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_materia' => 'required|exists:materias,id_materia',
            'fecha' => 'required|date',
            'estados' => 'required|array',
        ]);

        foreach ($request->estados as $id_estudiante => $estado) {
            Asistencia::updateOrCreate(
                [
                    'id_estudiante' => $id_estudiante,
                    'id_materia' => $request->id_materia,
                    'fecha' => $request->fecha,
                ],
                [
                    'estado' => $estado,
                ]
            );
        }

        return redirect()->route('asistencias.index')->with('success', 'Asistencia registrada.');
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();
        return redirect()->route('asistencias.index')->with('success', 'Registro eliminado.');
    }
}