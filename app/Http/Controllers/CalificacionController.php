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
        $calificaciones = Calificacion::with(['estudiante', 'materia'])->get();
        return view('calificaciones.index', compact('calificaciones'));
    }

    public function create()
    {
        $estudiantes = User::where('rol', 'estudiante')->get();
        $materias = Materia::all();
        return view('calificaciones.create', compact('estudiantes', 'materias'));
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
                'email' => strtolower($nombre . '.' . $apellido . rand(1,999)) . '@edutrack.com',
                'contrasena' => '1234',
                'rol' => 'estudiante',
                'id_institucion' => 1,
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
        $estudiantes = User::where('rol', 'estudiante')->get();
        $materias = Materia::all();
        return view('calificaciones.edit', compact('calificacion', 'estudiantes', 'materias'));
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