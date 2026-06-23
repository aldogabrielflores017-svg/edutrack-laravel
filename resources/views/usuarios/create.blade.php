<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Nuevo Usuario</h1>
    </div>

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        <div class="form-row">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-row">
            <label>Apellido</label>
            <input type="text" name="apellido" required>
        </div>

        <div class="form-row">
            <label>Contraseña</label>
            <input type="password" name="contrasena" required>
        </div>

        <div class="form-row">
            <label>Rol</label>
            <select name="rol" required>
                <option value="" disabled selected>Selecciona un rol</option>
                <option value="estudiante">Estudiante</option>
                <option value="docente">Docente</option>
            </select>
        </div>

        <p style="font-size:0.85em;color:#666;margin:4px 0 12px;">
            El correo se generará automáticamente con @edutrack.edu.bo
        </p>

        <button type="submit" class="btn btn-primary btn-block">Crear usuario</button>
    </form>

    <br>
    <a href="{{ route('usuarios.index') }}">← Volver a usuarios</a>
</div>
</x-app-layout>