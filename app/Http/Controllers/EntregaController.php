<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\Tarea;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntregaController extends Controller
{
    // Revisa si la tarea ya cerró (hora de Bolivia)
    private function yaCerro(Tarea $tarea)
    {
        $cierre = Carbon::parse(substr($tarea->fecha_limite, 0, 10) . ' ' . $tarea->hora_cierre, 'America/La_Paz');

        return now('America/La_Paz')->gt($cierre);
    }

    // Entrega del estudiante actual en esa tarea
    private function miEntrega(Tarea $tarea)
    {
        return DB::table('entregas')
            ->where('id_tarea', $tarea->id_tarea)
            ->where('id_estudiante', auth()->user()->id_usuario);
    }

    public function store(Request $request, Tarea $tarea)
    {
        Materia::exigirAbierto($tarea->id_materia, $tarea->parcial);

        if ($this->yaCerro($tarea)) {
            return redirect()->route('tareas.index')
                ->with('success', 'La tarea ya cerró, no se puede subir.');
        }

        $request->validate([
            'archivo' => 'required|file|max:20480',
        ]);

        $ruta = $request->file('archivo')->store('entregas', 'public');

        DB::table('entregas')->updateOrInsert(
            [
                'id_tarea' => $tarea->id_tarea,
                'id_estudiante' => auth()->user()->id_usuario,
            ],
            [
                'fecha_entrega' => now('America/La_Paz')->toDateString(),
                'estado' => 'entregado',
                'archivo' => $ruta,
                'nombre_archivo' => $request->file('archivo')->getClientOriginalName(),
            ]
        );

        return redirect()->route('tareas.index')->with('success', 'Entrega subida correctamente.');
    }

    public function destroy(Tarea $tarea)
    {
        Materia::exigirAbierto($tarea->id_materia, $tarea->parcial);

        if ($this->yaCerro($tarea) || $this->miEntrega($tarea)->whereNotNull('nota')->exists()) {
            return redirect()->route('tareas.index')
                ->with('success', 'No se puede quitar: la tarea cerró o ya tiene nota.');
        }

        $this->miEntrega($tarea)->delete();

        return redirect()->route('tareas.index')->with('success', 'Entrega eliminada.');
    }

    // El docente de la materia (o el admin) pone la nota
    public function calificar(Request $request, Tarea $tarea, $estudiante)
    {
        $usuario = auth()->user();
        $materia = $tarea->materia;

        abort_unless(
            $materia->id_institucion == $usuario->id_institucion &&
            ($usuario->rol === 'administrador' || $materia->id_docente == $usuario->id_usuario),
            403
        );

        Materia::exigirAbierto($tarea->id_materia, $tarea->parcial);

        $request->validate(['nota' => 'required|integer|min:0|max:100']);

        DB::table('entregas')
            ->where('id_tarea', $tarea->id_tarea)
            ->where('id_estudiante', $estudiante)
            ->update(['nota' => $request->nota]);

        return redirect()->route('tareas.index')->with('success', 'Nota guardada.');
    }
}