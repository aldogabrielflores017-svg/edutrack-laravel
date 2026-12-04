<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header"><h1>Editar Tarea</h1></div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('tareas.update', $tarea->id_tarea) }}">
        @csrf @method('PUT')
        <div class="form-row">
            <label>Título</label>
            <input type="text" name="titulo" value="{{ $tarea->titulo }}" required>
        </div>
        <div class="form-row">
            <label>Descripción</label>
            <textarea name="descripcion" rows="4" style="width:100%;padding:10px;">{{ $tarea->descripcion }}</textarea>
        </div>
        <div class="form-row">
            <label>Materia</label>
            <input type="text" value="{{ $tarea->materia->nombre }}" disabled>
        </div>
        <div class="form-row">
            <label>Parcial</label>
            <select name="parcial" required>
                @foreach([1, 2, 3] as $p)
                    <option value="{{ $p }}" @selected($tarea->parcial == $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-row">
            <label>Fecha límite</label>
            <input type="date" name="fecha_limite" value="{{ substr($tarea->fecha_limite, 0, 10) }}" required>
        </div>
        <div class="form-row">
            <label>Hora de cierre</label>
            <input type="time" name="hora_cierre" value="{{ substr($tarea->hora_cierre, 0, 5) }}" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Actualizar tarea</button>
    </form>

    <br><a href="{{ route('tareas.index') }}">← Volver a tareas</a>
</div>
</x-app-layout>