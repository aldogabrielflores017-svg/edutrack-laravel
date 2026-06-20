<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Nueva Tarea</h1>
    </div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('tareas.store') }}">
        @csrf

        <div class="form-row">
            <label>Título</label>
            <input type="text" name="titulo" placeholder="Escribe el título de la tarea..." required>
        </div>

        <div class="form-row">
            <label>Descripción</label>
            <textarea name="descripcion" rows="4" placeholder="Descripción de la tarea..." style="border:1.5px solid #c8d0e0;border-radius:7px;padding:0.6rem 0.85rem;font-size:1rem;background:#f7f9fc;color:#1a2e5a;width:100%;"></textarea>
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
            <label>Fecha límite</label>
            <input type="date" name="fecha_limite" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Publicar tarea</button>
    </form>

    <br>
    <a href="{{ route('tareas.index') }}">← Volver a tareas</a>
</div>
</x-app-layout>