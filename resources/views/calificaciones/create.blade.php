<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Nueva Calificación</h1>
    </div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('calificaciones.store') }}">
        @csrf

        <div class="form-row">
            <label>Nombre del Estudiante</label>
            <input type="text" name="nombre_estudiante" placeholder="Escribe el nombre completo..." autocomplete="off" required list="lista-estudiantes">
            <datalist id="lista-estudiantes">
                @foreach($estudiantes as $e)
                    <option value="{{ $e->nombre }} {{ $e->apellido }}">
                @endforeach
            </datalist>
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

        <div class="form-row">
            <label>{{ $tipo }}</label>
            <select name="parcial" required>
                <option value="" disabled selected>Selecciona el {{ $tipo }}</option>
                <option value="1">{{ $tipo }} 1</option>
                <option value="2">{{ $tipo }} 2</option>
                <option value="3">{{ $tipo }} 3</option>
            </select>
        </div>

        <div class="form-row">
            <label>Nota (0 - 100)</label>
            <input type="number" name="nota" min="0" max="100" step="0.01" required>
        </div>

        <div class="form-row">
            <label>Fecha</label>
            <input type="date" name="fecha" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Guardar calificación</button>
    </form>

    <br>
    <a href="{{ route('calificaciones.index') }}">← Volver a calificaciones</a>
</div>
</x-app-layout>