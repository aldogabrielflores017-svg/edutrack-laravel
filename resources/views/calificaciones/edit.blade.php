<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Editar Calificación</h1>
    </div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('calificaciones.update', $calificacion->id_calificacion) }}">
        @csrf @method('PUT')

        <div class="form-row">
            <label>Estudiante</label>
            <input type="text" value="{{ $calificacion->estudiante->nombre }} {{ $calificacion->estudiante->apellido }}" disabled>
        </div>

        <div class="form-row">
            <label>Materia</label>
            <input type="text" value="{{ $calificacion->materia->nombre }}" disabled>
        </div>

        <div class="form-row">
            <label>Parcial</label>
            <select name="parcial" required>
                <option value="1" {{ $calificacion->parcial == 1 ? 'selected' : '' }}>Parcial 1</option>
                <option value="2" {{ $calificacion->parcial == 2 ? 'selected' : '' }}>Parcial 2</option>
                <option value="3" {{ $calificacion->parcial == 3 ? 'selected' : '' }}>Parcial 3</option>
            </select>
        </div>

        <div class="form-row">
            <label>Nota (0 - 100)</label>
            <input type="number" name="nota" value="{{ $calificacion->nota }}" min="0" max="100" step="0.01" required>
        </div>

        <div class="form-row">
            <label>Fecha</label>
            <input type="date" name="fecha" value="{{ $calificacion->fecha }}" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Actualizar calificación</button>
    </form>

    <br>
    <a href="{{ route('calificaciones.index') }}">← Volver a calificaciones</a>
</div>
</x-app-layout>