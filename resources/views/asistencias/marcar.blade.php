<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Marcar Asistencia</h1>
    </div>

    <p><strong>Materia:</strong> {{ $materia->nombre }} &nbsp; | &nbsp; <strong>Fecha:</strong> {{ $fecha }}</p>

    @if($estudiantes->count() == 0)
        <p>No hay estudiantes registrados en tu institución todavía.</p>
    @else
    <form method="POST" action="{{ route('asistencias.store') }}">
        @csrf
        <input type="hidden" name="id_materia" value="{{ $materia->id_materia }}">
        <input type="hidden" name="fecha" value="{{ $fecha }}">

        <table class="edu-table">
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Presente</th>
                    <th>Ausente</th>
                    <th>Justificado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($estudiantes as $e)
                <tr>
                    <td>{{ $e->nombre }} {{ $e->apellido }}</td>
                    <td style="text-align:center;">
                        <input type="radio" name="estados[{{ $e->id_usuario }}]" value="presente" checked>
                    </td>
                    <td style="text-align:center;">
                        <input type="radio" name="estados[{{ $e->id_usuario }}]" value="ausente">
                    </td>
                    <td style="text-align:center;">
                        <input type="radio" name="estados[{{ $e->id_usuario }}]" value="justificado">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <br>
        <button type="submit" class="btn btn-primary btn-block">Guardar asistencia</button>
    </form>
    @endif

    <br>
    <a href="{{ route('asistencias.create') }}">← Volver</a>
</div>
</x-app-layout>