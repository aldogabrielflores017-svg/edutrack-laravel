<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MateriaController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->rol === 'administrador', 403);
        $id = auth()->user()->id_institucion;

        return view('materias.index', [
            'materias' => Materia::with('docente')->where('id_institucion', $id)->get(),
            'docentes' => User::where('rol', 'docente')->where('id_institucion', $id)->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->rol === 'administrador', 403);
        $id = auth()->user()->id_institucion;

        $data = $request->validate([
            'nombre'      => 'required|string|max:100',
            'id_docente'  => ['required', Rule::exists('usuarios', 'id_usuario')->where('rol', 'docente')->where('id_institucion', $id)],
            'dia'         => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin'    => 'required|date_format:H:i|after:hora_inicio',
            'aula'        => 'required|string|max:50',
        ]);

        // Evita cruces de horario
        $cruce = Materia::where('id_institucion', $id)
            ->where('dia', $data['dia'])
            ->where('hora_inicio', '<', $data['hora_fin'])
            ->where('hora_fin', '>', $data['hora_inicio'])
            ->where(fn ($q) => $q->where('id_docente', $data['id_docente'])->orWhere('aula', $data['aula']))
            ->exists();

        if ($cruce) {
            return back()->withInput()->withErrors(['dia' => 'El docente o el aula ya están ocupados a esa hora.']);
        }

        Materia::create($data + ['id_institucion' => $id]);

        return redirect()->route('materias.index')->with('success', 'Materia creada.');
    }

    // Solo el admin de la institución
    private function verificarAdmin(Materia $materia)
    {
        $usuario = auth()->user();
        abort_unless($usuario->rol === 'administrador' && $materia->id_institucion == $usuario->id_institucion, 403);
    }

    public function cerrar(Materia $materia)
    {
        $this->verificarAdmin($materia);

        if ($materia->cerrado_hasta < 3) {
            $n = $materia->cerrado_hasta + 1;
            $materia->update([
                'cerrado_hasta' => $n,
                'cerrado_p' . $n . '_en' => now(),
            ]);
        }

        return redirect()->route('materias.index')->with('success', 'Parcial cerrado.');
    }

    public function reabrir(Materia $materia)
    {
        $this->verificarAdmin($materia);

        if ($materia->cerrado_hasta < 1) {
            return redirect()->route('materias.index');
        }

        if (! $materia->puedeReabrir()) {
            return redirect()->route('materias.index')
                ->withErrors(['parcial' => 'Ya pasó el plazo de ' . Materia::DIAS_PARA_REABRIR . ' días para reabrir este parcial.']);
        }

        $n = $materia->cerrado_hasta;
        $materia->update([
            'cerrado_hasta' => $n - 1,
            'cerrado_p' . $n . '_en' => null,
        ]);

        return redirect()->route('materias.index')->with('success', 'Parcial reabierto.');
    }
}