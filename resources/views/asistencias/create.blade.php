<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Tomar Asistencia</h1>
    </div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('asistencias.cargar') }}">
        @csrf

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
            <label>Fecha</label>
            <input type="date" name="fecha" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Cargar lista de estudiantes</button>
    </form>

    <br>
    <a href="{{ route('asistencias.index') }}">← Volver a asistencias</a>
</div>
</x-app-layout>