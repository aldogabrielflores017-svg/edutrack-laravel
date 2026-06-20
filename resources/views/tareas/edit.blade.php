<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Editar Tarea</h1>
    </div>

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
            <textarea name="descripcion" rows="4" style="border:1.5px solid #c8d0e0;border-radius:7px;padding:0.6rem 0.85rem;font-size:1rem;background:#f7f9fc;color:#1a2e5a;width:100%;">{{ $tarea->descripcion }}</textarea>
        </div>

        <div class="form-row">
            <label>Materia</label>
            <input type="text" value="{{ $tarea->materia->nombre }}" disabled>
        </div>

        <div class="form-row">
            <label>Fecha límite</label>
            <input type="date" name="fecha_limite" value="{{ $tarea->fecha_limite }}" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Actualizar tarea</button>
    </form>

    <br>
    <a href="{{ route('tareas.index') }}">← Volver a tareas</a>
</div>
</x-app-layout>