<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Materia;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with('materia')->get();
        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        $materias = Materia::all();
        return view('tareas.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'      => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'fecha_limite'=> 'required|date',
            'id_materia'  => 'required|exists:materias,id_materia',
        ]);

        Tarea::create($request->all());
        return redirect()->route('tareas.index')->with('success', 'Tarea publicada.');
    }

    public function edit(Tarea $tarea)
    {
        $materias = Materia::all();
        return view('tareas.edit', compact('tarea', 'materias'));
    }

    public function update(Request $request, Tarea $tarea)
    {
        $request->validate([
            'titulo'      => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'fecha_limite'=> 'required|date',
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