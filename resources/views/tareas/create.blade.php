<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header"><h1>Nueva Tarea</h1></div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('tareas.store') }}">
        @csrf
        <div class="form-row">
            <label>Título</label>
            <input type="text" name="titulo" required>
        </div>
        <div class="form-row">
            <label>Descripción</label>
            <textarea name="descripcion" rows="4" style="width:100%;padding:10px;"></textarea>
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
            <label>Parcial</label>
            <select name="parcial" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
        </div>
        <div class="form-row">
            <label>Fecha límite</label>
            <input type="date" name="fecha_limite" required>
        </div>
        <div class="form-row">
            <label>Hora de cierre</label>
            <input type="time" name="hora_cierre" value="23:59" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Publicar tarea</button>
    </form>

    <br><a href="{{ route('tareas.index') }}">← Volver a tareas</a>
</div>
</x-app-layout>