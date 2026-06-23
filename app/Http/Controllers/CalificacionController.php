<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\User;
use App\Models\Materia;
use Illuminate\Http\Request;

class CalificacionController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();

        if ($usuario->rol === 'estudiante') {
            $calificaciones = Calificacion::with(['estudiante', 'materia'])
                ->where('id_estudiante', $usuario->id_usuario)
                ->get();
        } else {
            $calificaciones = Calificacion::with(['estudiante', 'materia'])
                ->whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })->get();
        }

        return view('calificaciones.index', compact('calificaciones'));
    }

    public function create()
    {
        $usuario = auth()->user();
        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->get();
        $tipo = $usuario->id_institucion == 1 ? 'Examen' : 'Parcial';
        return view('calificaciones.create', compact('estudiantes', 'materias', 'tipo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_estudiante' => 'required|string',
            'id_materia' => 'required|exists:materias,id_materia',
            'parcial' => 'required|integer|min:1|max:3',
            'nota' => 'required|numeric|min:0|max:100',
            'fecha' => 'required|date',
        ]);

        $partes = explode(' ', trim($request->nombre_estudiante), 2);
        $nombre = $partes[0];
        $apellido = $partes[1] ?? '';

        $estudiante = User::firstOrCreate(
            ['nombre' => $nombre, 'apellido' => $apellido, 'rol' => 'estudiante'],
            [
                'email' => strtolower($nombre . '.' . $apellido . rand(1,999)) . '@edutrack.edu.bo',
                'contrasena' => '1234',
                'rol' => 'estudiante',
                'id_institucion' => auth()->user()->id_institucion,
            ]
        );

        Calificacion::create([
            'id_estudiante' => $estudiante->id_usuario,
            'id_materia' => $request->id_materia,
            'parcial' => $request->parcial,
            'nota' => $request->nota,
            'fecha' => $request->fecha,
        ]);

        return redirect()->route('calificaciones.index')->with('success', 'Calificación registrada.');
    }

    public function edit(Calificacion $calificacion)
    {
        $usuario = auth()->user();
        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->get();
        $tipo = $usuario->id_institucion == 1 ? 'Examen' : 'Parcial';
        return view('calificaciones.edit', compact('calificacion', 'estudiantes', 'materias', 'tipo'));
    }

    public function update(Request $request, Calificacion $calificacion)
    {
        $request->validate([
            'parcial' => 'required|integer|min:1|max:3',
            'nota' => 'required|numeric|min:0|max:100',
            'fecha' => 'required|date',
        ]);

        $calificacion->update($request->only(['parcial', 'nota', 'fecha']));
        return redirect()->route('calificaciones.index')->with('success', 'Calificación actualizada.');
    }

    public function destroy(Calificacion $calificacion)
    {
        $calificacion->delete();
        return redirect()->route('calificaciones.index')->with('success', 'Calificación eliminada.');
    }
}