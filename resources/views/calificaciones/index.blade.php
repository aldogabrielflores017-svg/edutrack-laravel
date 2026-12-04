<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Calificaciones</h1>
        @if(auth()->user()->rol != 'estudiante')
        <a href="{{ route('calificaciones.create') }}" class="btn btn-primary">+ Nueva calificación</a>
        @endif
    </div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @php $tipo = auth()->user()->id_institucion == 1 ? 'Examen' : 'Parcial'; @endphp

    <form method="GET" action="{{ route('calificaciones.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
        @if(auth()->user()->rol != 'estudiante')
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar estudiante" style="padding:10px;">
        @endif
        <select name="materia" style="padding:10px;">
            <option value="">Todas las materias</option>
            @foreach($materias as $m)
            <option value="{{ $m->id_materia }}" @selected(request('materia') == $m->id_materia)>{{ $m->nombre }}</option>
            @endforeach
        </select>
        <input type="date" name="fecha" value="{{ request('fecha') }}" style="padding:10px;">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="{{ route('calificaciones.index') }}" class="btn-edit">Limpiar</a>
    </form>

    {{-- Plata: resumen del estudiante --}}
    @if(auth()->user()->rol == 'estudiante' && !request('fecha'))
        <h2 style="margin-bottom:10px;">📊 Mi resumen</h2>
        <table class="edu-table" style="margin-bottom:25px;">
            <thead><tr><th>Materia</th><th>P1</th><th>P2</th><th>P3</th><th>Nota final</th></tr></thead>
            <tbody>
                @foreach($calificaciones->groupBy('id_materia') as $idMateria => $notas)
                    @php
                        $parciales = [];
                        foreach ([1, 2, 3] as $p) {
                            $examen = optional($notas->firstWhere('parcial', $p))->nota;
                            $tareas = \Illuminate\Support\Facades\DB::table('entregas')
                                ->join('tareas', 'tareas.id_tarea', '=', 'entregas.id_tarea')
                                ->where('entregas.id_estudiante', auth()->user()->id_usuario)
                                ->where('tareas.id_materia', $idMateria)
                                ->where('tareas.parcial', $p)
                                ->avg('entregas.nota');

                            // Tareas 40% y examen 60%
                            $parciales[$p] = $examen === null ? null
                                : ($tareas === null ? $examen : $tareas * 0.40 + $examen * 0.60);
                        }
                        $final = ($parciales[1] ?? 0) * 0.35 + ($parciales[2] ?? 0) * 0.35 + ($parciales[3] ?? 0) * 0.30;
                    @endphp
                    <tr>
                        <td>{{ $notas->first()->materia->nombre }}</td>
                        @foreach($parciales as $n)
                            <td>{{ $n === null ? '--' : round($n, 1) }}</td>
                        @endforeach
                        <td><strong>{{ round($final) }} {{ round($final) >= 51 ? '✅' : '⏳' }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- Oro: alumnos en riesgo --}}
    @if(auth()->user()->rol != 'estudiante')
        @php
            $riesgo = $calificaciones->groupBy(fn ($c) => $c->id_estudiante . '-' . $c->id_materia)
                ->filter(fn ($n) => $n->avg('nota') < 51);
        @endphp
        <div style="padding:15px;margin-bottom:20px;border-radius:8px;background:{{ $riesgo->count() ? '#fdecea' : '#d4edda' }};">
            <strong>🚨 Casos en riesgo (promedio de exámenes menor a 51): {{ $riesgo->count() }}</strong>
            @foreach($riesgo as $notas)
                <div>{{ $notas->first()->estudiante->nombre }} {{ $notas->first()->estudiante->apellido }}
                    · {{ $notas->first()->materia->nombre }}: {{ round($notas->avg('nota'), 1) }}</div>
            @endforeach
        </div>
    @endif

    <table class="edu-table">
        <thead>
            <tr>
                @if(auth()->user()->rol != 'estudiante')
                <th>Estudiante</th>
                @endif
                <th>Materia</th>
                <th>{{ $tipo }}</th>
                <th>Nota</th>
                <th>Fecha</th>
                @if(auth()->user()->rol != 'estudiante')
                <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($calificaciones as $c)
            <tr>
                @if(auth()->user()->rol != 'estudiante')
                <td>{{ $c->estudiante->nombre }} {{ $c->estudiante->apellido }}</td>
                @endif
                <td>{{ $c->materia->nombre }}</td>
                <td>{{ $tipo }} {{ $c->parcial }}</td>
                <td>{{ $c->nota }}</td>
                <td>{{ $c->fecha }}</td>
                @if(auth()->user()->rol != 'estudiante')
                <td>
                    <a href="{{ route('calificaciones.edit', $c->id_calificacion) }}" class="btn-edit">Editar</a>
                    <form method="POST" action="{{ route('calificaciones.destroy', $c->id_calificacion) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($calificaciones->isEmpty())
        <p>No se encontraron calificaciones.</p>
    @endif

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>