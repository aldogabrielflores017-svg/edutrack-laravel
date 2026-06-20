<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Calificaciones</h1>
        <a href="{{ route('calificaciones.create') }}" class="btn btn-primary">+ Nueva calificación</a>
    </div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <table class="edu-table">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Materia</th>
                <th>Parcial</th>
                <th>Nota</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calificaciones as $c)
            <tr>
                <td>{{ $c->estudiante->nombre }} {{ $c->estudiante->apellido }}</td>
                <td>{{ $c->materia->nombre }}</td>
                <td>{{ $c->parcial }}</td>
                <td>{{ $c->nota }}</td>
                <td>{{ $c->fecha }}</td>
                <td>
                    <a href="{{ route('calificaciones.edit', $c->id_calificacion) }}">Editar</a>
                    <form method="POST" action="{{ route('calificaciones.destroy', $c->id_calificacion) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>