<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\User;
use App\Models\Materia;
use Illuminate\Http\Request;

class CalificacionController extends Controller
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

    // Revisa si ya existe esa nota
    private function yaExiste($estudiante, $materia, $parcial, $excepto = null)
    {
        return Calificacion::where('id_estudiante', $estudiante)
            ->where('id_materia', $materia)
            ->where('parcial', $parcial)
            ->when($excepto, fn ($q) => $q->where('id_calificacion', '!=', $excepto))
            ->exists();
    }

    public function index(Request $request)
    {
        $usuario = auth()->user();
        $materias = $this->misMaterias();

        $calificaciones = Calificacion::with(['estudiante', 'materia'])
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
            ->get();

        return view('calificaciones.index', compact('calificaciones', 'materias'));
    }

    public function create()
    {
        $usuario = auth()->user();
        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();
        $materias = $this->misMaterias();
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

        $this->verificarMateria($request->id_materia);

        $partes = explode(' ', trim($request->nombre_estudiante), 2);
        $nombre = $partes[0];
        $apellido = $partes[1] ?? '';

        $estudiante = User::firstOrCreate(
            ['nombre' => $nombre, 'apellido' => $apellido, 'rol' => 'estudiante'],
            [
                'email' => strtolower($nombre . '.' . str_replace(' ', '', $apellido) . rand(1,999)) . '@edutrack.edu.bo',
                'contrasena' => '1234',
                'rol' => 'estudiante',
                'id_institucion' => auth()->user()->id_institucion,
            ]
        );

        if ($this->yaExiste($estudiante->id_usuario, $request->id_materia, $request->parcial)) {
            return back()->withInput()->withErrors(['parcial' => 'Esa nota ya existe. Edítala desde la lista.']);
        }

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
        $this->verificarMateria($calificacion->id_materia);

        $usuario = auth()->user();
        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();
        $materias = $this->misMaterias();
        $tipo = $usuario->id_institucion == 1 ? 'Examen' : 'Parcial';
        return view('calificaciones.edit', compact('calificacion', 'estudiantes', 'materias', 'tipo'));
    }

    public function update(Request $request, Calificacion $calificacion)
    {
        $this->verificarMateria($calificacion->id_materia);

        $request->validate([
            'parcial' => 'required|integer|min:1|max:3',
            'nota' => 'required|numeric|min:0|max:100',
            'fecha' => 'required|date',
        ]);

        if ($this->yaExiste($calificacion->id_estudiante, $calificacion->id_materia, $request->parcial, $calificacion->id_calificacion)) {
            return back()->withInput()->withErrors(['parcial' => 'Ya existe otra nota de ese parcial.']);
        }

        $calificacion->update($request->only(['parcial', 'nota', 'fecha']));
        return redirect()->route('calificaciones.index')->with('success', 'Calificación actualizada.');
    }

    public function destroy(Calificacion $calificacion)
    {
        $this->verificarMateria($calificacion->id_materia);
        $calificacion->delete();
        return redirect()->route('calificaciones.index')->with('success', 'Calificación eliminada.');
    }
}