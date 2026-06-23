<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Inscripción de Estudiantes</h1>
    </div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="auth-error">{{ session('error') }}</div>
    @endif

    <div style="background:#f7f9fc;border:1.5px solid #c8d0e0;border-radius:10px;padding:1.5rem;margin-bottom:2rem;">
        <h2 style="margin-bottom:1rem;">Inscribir estudiante a una materia</h2>
        <form method="POST" action="{{ route('inscripciones.store') }}">
            @csrf

            <div class="form-row">
                <label>Estudiante</label>
                <select name="id_estudiante" required>
                    <option value="" disabled selected>Selecciona un estudiante</option>
                    @foreach($estudiantes as $e)
                        <option value="{{ $e->id_usuario }}">{{ $e->nombre }} {{ $e->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <label>Materia</label>
                <select name="id_materia" required>
                    <option value="" disabled selected>Selecciona una materia</option>
                    @foreach($materias as $m)
                        <option value="{{ $m->id_materia }}">{{ $m->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Inscribir</button>
        </form>
    </div>

    <h2 style="margin-bottom:0.5rem;">Inscripciones actuales</h2>
    <table class="edu-table">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Materia</th>
                <th>Fecha de inscripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $e)
                @php
                    $inscripciones = \Illuminate\Support\Facades\DB::table('inscripciones')
                        ->join('materias', 'inscripciones.id_materia', '=', 'materias.id_materia')
                        ->where('inscripciones.id_estudiante', $e->id_usuario)
                        ->select('inscripciones.*', 'materias.nombre as nombre_materia')
                        ->get();
                @endphp
                @foreach($inscripciones as $ins)
                <tr>
                    <td>{{ $e->nombre }} {{ $e->apellido }}</td>
                    <td>{{ $ins->nombre_materia }}</td>
                    <td>{{ $ins->fecha_inscripcion }}</td>
                    <td>
                        <form method="POST" action="{{ route('inscripciones.destroy') }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <input type="hidden" name="id_estudiante" value="{{ $e->id_usuario }}">
                            <input type="hidden" name="id_materia" value="{{ $ins->id_materia }}">
                            <button type="submit" class="btn-delete" onclick="return confirm('¿Eliminar inscripción?')">Quitar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>