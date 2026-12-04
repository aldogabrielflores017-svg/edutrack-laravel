<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Materia;
use App\Models\User;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    // El docente solo ve sus materias; los demás ven las de su institución
    private function misMaterias()
    {
        $usuario = auth()->user();

        return Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->when($usuario->rol === 'docente', function($q) use ($usuario) {
                $q->where('id_docente', $usuario->id_usuario);
            })
            ->get();
    }

    private function verificarMateria($idMateria)
    {
        abort_unless($this->misMaterias()->contains('id_materia', $idMateria), 403);
    }

    public function index(Request $request)
    {
        $usuario = auth()->user();
        $materias = $this->misMaterias();

        $asistencias = Asistencia::with(['estudiante', 'materia'])
            ->whereIn('id_materia', $materias->pluck('id_materia'))
            ->when($usuario->rol === 'estudiante', function($q) use ($usuario) {
                $q->where('id_estudiante', $usuario->id_usuario);
            })
            ->when($request->buscar, function($q, $texto) {
                $q->whereHas('estudiante', function($e) use ($texto) {
                    $e->whereRaw("CONCAT(nombre, ' ', apellido) LIKE ?", ["%{$texto}%"]);
                });
            })
            ->when($request->materia, function($q, $materia) {
                $q->where('id_materia', $materia);
            })
            ->when($request->fecha, function($q, $fecha) {
                $q->whereDate('fecha', $fecha);
            })
            ->orderBy('fecha', 'desc')
            ->get();

        return view('asistencias.index', compact('asistencias', 'materias'));
    }

    public function create()
    {
        $materias = $this->misMaterias();
        return view('asistencias.create', compact('materias'));
    }

    public function cargarEstudiantes(Request $request)
    {
        $request->validate([
            'id_materia' => 'required|exists:materias,id_materia',
            'fecha' => 'required|date',
        ]);

        $this->verificarMateria($request->id_materia);

        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', auth()->user()->id_institucion)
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

        $this->verificarMateria($request->id_materia);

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
        $this->verificarMateria($asistencia->id_materia);
        $asistencia->delete();
        return redirect()->route('asistencias.index')->with('success', 'Registro eliminado.');
    }
}