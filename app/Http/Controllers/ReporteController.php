<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Asistencia;
use App\Models\Tarea;
use App\Models\User;
use App\Models\Materia;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();

        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();

        // Notas por estudiante (parcial 1, 2, 3)
        $notas_estudiantes = [];
        foreach ($estudiantes as $e) {
            $notas = Calificacion::with('materia')
                ->where('id_estudiante', $e->id_usuario)
                ->whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })
                ->get()
                ->groupBy('parcial');

            $p1 = isset($notas[1]) ? $notas[1]->avg('nota') : null;
            $p2 = isset($notas[2]) ? $notas[2]->avg('nota') : null;
            $p3 = isset($notas[3]) ? $notas[3]->avg('nota') : null;

            $promedio_final = null;
            if ($p1 !== null || $p2 !== null || $p3 !== null) {
                $suma = 0;
                $peso = 0;
                if ($p1 !== null) { $suma += $p1 * 0.35; $peso += 0.35; }
                if ($p2 !== null) { $suma += $p2 * 0.35; $peso += 0.35; }
                if ($p3 !== null) { $suma += $p3 * 0.30; $peso += 0.30; }
                $promedio_final = $peso > 0 ? round($suma / $peso, 2) : null;
            }

            $notas_estudiantes[] = [
                'nombre'   => $e->nombre . ' ' . $e->apellido,
                'parcial1' => $p1 !== null ? round($p1, 2) : null,
                'parcial2' => $p2 !== null ? round($p2, 2) : null,
                'parcial3' => $p3 !== null ? round($p3, 2) : null,
                'promedio' => $promedio_final,
            ];
        }

        // Asistencias por estudiante
        $asistencias_estudiantes = [];
        foreach ($estudiantes as $e) {
            $asistencias = Asistencia::whereHas('materia', function($q) use ($usuario) {
                    $q->where('id_institucion', $usuario->id_institucion);
                })
                ->where('id_estudiante', $e->id_usuario)
                ->get();

            $asistencias_estudiantes[] = [
                'nombre'      => $e->nombre . ' ' . $e->apellido,
                'presentes'   => $asistencias->where('estado', 'presente')->count(),
                'ausentes'    => $asistencias->where('estado', 'ausente')->count(),
                'con_permiso' => $asistencias->where('estado', 'justificado')->count(),
            ];
        }

        // Entregas con nota
        $tareas_institucion = Tarea::with('materia')
            ->whereHas('materia', function($q) use ($usuario) {
                $q->where('id_institucion', $usuario->id_institucion);
            })->get();

        $entregas = DB::table('entregas')
            ->join('usuarios', 'entregas.id_estudiante', '=', 'usuarios.id_usuario')
            ->join('tareas', 'entregas.id_tarea', '=', 'tareas.id_tarea')
            ->join('materias', 'tareas.id_materia', '=', 'materias.id_materia')
            ->whereIn('entregas.id_tarea', $tareas_institucion->pluck('id_tarea'))
            ->select(
                'usuarios.nombre',
                'usuarios.apellido',
                'usuarios.id_usuario',
                'tareas.titulo',
                'tareas.id_tarea',
                'materias.nombre as materia',
                'entregas.fecha_entrega',
                'entregas.estado'
            )
            ->get();

        $total_entregas = $entregas->count();

        $resumen = [
            'total_estudiantes'  => $estudiantes->count(),
            'total_docentes'     => User::where('rol', 'docente')->where('id_institucion', $usuario->id_institucion)->count(),
            'total_entregas'     => $total_entregas,
            'total_tareas'       => $tareas_institucion->count(),
            'tareas_detalle'     => $tareas_institucion,
            'estudiantes_lista'  => $estudiantes,
        ];

        return view('reportes.index', compact('notas_estudiantes', 'asistencias_estudiantes', 'entregas', 'resumen'));
    }
}