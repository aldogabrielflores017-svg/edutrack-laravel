<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Editar Usuario</h1>
    </div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('usuarios.update', $usuario->id_usuario) }}">
        @csrf @method('PUT')

        <div class="form-row">
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ $usuario->nombre }}" required>
        </div>

        <div class="form-row">
            <label>Apellido</label>
            <input type="text" name="apellido" value="{{ $usuario->apellido }}" required>
        </div>

        <div class="form-row">
            <label>Correo</label>
            <input type="text" value="{{ $usuario->email }}" disabled>
        </div>

        <div class="form-row">
            <label>Rol</label>
            <select name="rol" required>
                <option value="estudiante" {{ $usuario->rol == 'estudiante' ? 'selected' : '' }}>Estudiante</option>
                <option value="docente" {{ $usuario->rol == 'docente' ? 'selected' : '' }}>Docente</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Actualizar usuario</button>
    </form>

    <br>
    <a href="{{ route('usuarios.index') }}">← Volver a usuarios</a>
</div>
</x-app-layout>