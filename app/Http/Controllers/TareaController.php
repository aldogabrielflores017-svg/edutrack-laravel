<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Materia;
use App\Models\Entrega;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    // El docente solo ve sus materias; admin y estudiante ven las de su institución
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

    public function index(Request $request)
    {
        $usuario = auth()->user();
        $materias = $this->misMaterias();

        $tareas = Tarea::with('materia')
            ->whereIn('id_materia', $materias->pluck('id_materia'))
            ->when($request->buscar, function($q, $texto) {
                $q->where('titulo', 'like', "%{$texto}%");
            })
            ->when($request->fecha, function($q, $fecha) {
                $q->whereDate('fecha_limite', $fecha);
            })
            ->when($request->materia, function($q, $materia) {
                $q->where('id_materia', $materia);
            })
            ->get();

        if ($usuario->rol === 'estudiante') {
            $entregasPorTarea = Entrega::where('id_estudiante', $usuario->id_usuario)
                ->get()
                ->keyBy('id_tarea');

            return view('tareas.index', compact('tareas', 'materias', 'entregasPorTarea'));
        }

        $todasEntregas = Entrega::with('estudiante')
            ->whereIn('id_tarea', $tareas->pluck('id_tarea'))
            ->get()
            ->groupBy('id_tarea');

        return view('tareas.index', compact('tareas', 'materias', 'todasEntregas'));
    }

    public function create()
    {
        $materias = $this->misMaterias();
        return view('tareas.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => 'required|string|max:150',
            'descripcion'  => 'nullable|string',
            'fecha_limite' => 'required|date',
            'id_materia'   => 'required|exists:materias,id_materia',
        ]);

        abort_unless($this->misMaterias()->contains('id_materia', $request->id_materia), 403);

        Tarea::create($request->all());
        return redirect()->route('tareas.index')->with('success', 'Tarea publicada.');
    }

    public function edit(Tarea $tarea)
    {
        $materias = $this->misMaterias();
        abort_unless($materias->contains('id_materia', $tarea->id_materia), 403);
        return view('tareas.edit', compact('tarea', 'materias'));
    }

    public function update(Request $request, Tarea $tarea)
    {
        abort_unless($this->misMaterias()->contains('id_materia', $tarea->id_materia), 403);

        $request->validate([
            'titulo'       => 'required|string|max:150',
            'descripcion'  => 'nullable|string',
            'fecha_limite' => 'required|date',
        ]);

        $tarea->update($request->only(['titulo', 'descripcion', 'fecha_limite', 'hora_cierre', 'parcial']));    }

    public function destroy(Tarea $tarea)
    {
        abort_unless($this->misMaterias()->contains('id_materia', $tarea->id_materia), 403);

        // No se borra una tarea que ya tiene trabajos entregados
        if (Entrega::where('id_tarea', $tarea->id_tarea)->exists()) {
            return redirect()->route('tareas.index')
                ->with('success', 'No se puede eliminar: la tarea ya tiene entregas.');
        }

        $tarea->delete();
        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada.');
    }
}