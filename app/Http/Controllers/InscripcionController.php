<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();

        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();

        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->get();

        return view('inscripciones.index', compact('estudiantes', 'materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_estudiante' => 'required|exists:usuarios,id_usuario',
            'id_materia'    => 'required|exists:materias,id_materia',
        ]);

        $existe = DB::table('inscripciones')
            ->where('id_estudiante', $request->id_estudiante)
            ->where('id_materia', $request->id_materia)
            ->exists();

        if ($existe) {
            return redirect()->route('inscripciones.index')
                ->with('error', 'El estudiante ya está inscrito en esa materia.');
        }

        DB::table('inscripciones')->insert([
            'id_estudiante' => $request->id_estudiante,
            'id_materia'    => $request->id_materia,
            'fecha_inscripcion' => now()->toDateString(),
        ]);

        return redirect()->route('inscripciones.index')
            ->with('success', 'Estudiante inscrito correctamente.');
    }

    public function destroy(Request $request)
    {
        DB::table('inscripciones')
            ->where('id_estudiante', $request->id_estudiante)
            ->where('id_materia', $request->id_materia)
            ->delete();

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción eliminada.');
    }
}