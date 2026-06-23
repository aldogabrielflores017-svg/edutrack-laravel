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

    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>