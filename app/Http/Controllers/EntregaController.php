<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntregaController extends Controller
{
    public function store(Request $request, Tarea $tarea)
    {
        $request->validate([
            'archivo' => 'required|file|max:20480',
        ]);

        $usuario = auth()->user();

        $ruta = $request->file('archivo')->store('entregas', 'public');
        $nombreOriginal = $request->file('archivo')->getClientOriginalName();

        $hoy = now()->toDateString();
        $estado = $hoy > $tarea->fecha_limite ? 'tarde' : 'entregado';

        DB::table('entregas')->updateOrInsert(
            [
                'id_tarea' => $tarea->id_tarea,
                'id_estudiante' => $usuario->id_usuario,
            ],
            [
                'fecha_entrega' => $hoy,
                'estado' => $estado,
                'archivo' => $ruta,
                'nombre_archivo' => $nombreOriginal,
            ]
        );

        return redirect()->route('tareas.index')->with('success', 'Entrega subida correctamente.');
    }

    public function destroy(Tarea $tarea)
    {
        $usuario = auth()->user();

        DB::table('entregas')
            ->where('id_tarea', $tarea->id_tarea)
            ->where('id_estudiante', $usuario->id_usuario)
            ->delete();

        return redirect()->route('tareas.index')->with('success', 'Entrega eliminada.');
    }
}