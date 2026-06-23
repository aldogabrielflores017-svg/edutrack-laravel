<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Materia;
use App\Models\Entrega;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();
        $tareas = Tarea::with('materia')
            ->whereHas('materia', function($q) use ($usuario) {
                $q->where('id_institucion', $usuario->id_institucion);
            })->get();

        if ($usuario->rol === 'estudiante') {
            $misEntregas = Entrega::where('id_estudiante', $usuario->id_usuario)
                ->pluck('id_tarea')
                ->flip();

            $entregasPorTarea = Entrega::where('id_estudiante', $usuario->id_usuario)
                ->get()
                ->keyBy('id_tarea');

            return view('tareas.index', compact('tareas', 'entregasPorTarea'));
        }

        $todasEntregas = Entrega::with('estudiante')
            ->whereIn('id_tarea', $tareas->pluck('id_tarea'))
            ->get()
            ->groupBy('id_tarea');

        return view('tareas.index', compact('tareas', 'todasEntregas'));
    }

    public function create()
    {
        $usuario = auth()->user();
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->get();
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

        Tarea::create($request->all());
        return redirect()->route('tareas.index')->with('success', 'Tarea publicada.');
    }

    public function edit(Tarea $tarea)
    {
        $usuario = auth()->user();
        $materias = Materia::where('id_institucion', $usuario->id_institucion)
            ->where('nombre', '!=', 'Recreo')
            ->get();
        return view('tareas.edit', compact('tarea', 'materias'));
    }

    public function update(Request $request, Tarea $tarea)
    {
        $request->validate([
            'titulo'       => 'required|string|max:150',
            'descripcion'  => 'nullable|string',
            'fecha_limite' => 'required|date',
        ]);

        $tarea->update($request->only(['titulo', 'descripcion', 'fecha_limite']));
        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada.');
    }

    public function destroy(Tarea $tarea)
    {
        $tarea->delete();
        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada.');
    }
}