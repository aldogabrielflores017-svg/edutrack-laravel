<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Asistencias</h1>
        @if(auth()->user()->rol != 'estudiante')
        <a href="{{ route('asistencias.create') }}" class="btn btn-primary">+ Tomar asistencia</a>
        @endif
    </div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('asistencias.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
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
        <a href="{{ route('asistencias.index') }}" class="btn-edit">Limpiar</a>
    </form>

    <table class="edu-table">
        <thead>
            <tr>
                @if(auth()->user()->rol != 'estudiante')
                <th>Estudiante</th>
                @endif
                <th>Materia</th>
                <th>Fecha</th>
                <th>Estado</th>
                @if(auth()->user()->rol != 'estudiante')
                <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($asistencias as $a)
            <tr>
                @if(auth()->user()->rol != 'estudiante')
                <td>{{ $a->estudiante->nombre }} {{ $a->estudiante->apellido }}</td>
                @endif
                <td>{{ $a->materia->nombre }}</td>
                <td>{{ $a->fecha }}</td>
                <td>
                    @if($a->estado == 'presente')
                        <span style="color:#155724;">✓ Presente</span>
                    @elseif($a->estado == 'ausente')
                        <span style="color:#a94442;">✗ Ausente</span>
                    @else
                        <span style="color:#8a6d3b;">⚠ Justificado</span>
                    @endif
                </td>
                @if(auth()->user()->rol != 'estudiante')
                <td>
                    <form method="POST" action="{{ route('asistencias.destroy', $a->id_asistencia) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($asistencias->isEmpty())
        <p>No se encontraron asistencias.</p>
    @endif

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>