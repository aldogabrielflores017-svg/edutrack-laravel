<x-app-layout>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Crea tu cuenta en EduTrack</h2>

            @if ($errors->any())
                <div class="auth-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="form-row">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                </div>

                <div class="form-row">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" value="{{ old('apellido') }}" required>
                </div>

                <div class="form-row">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-row">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" required>
                </div>

                <div class="form-row">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol" required>
                        <option value="" disabled selected>Selecciona una opción</option>
                        <option value="estudiante">Estudiante</option>
                        <option value="docente">Docente</option>
                        <option value="administrador">Administrativo / Directivo</option>
                    </select>
                </div>

                <div class="form-row">
                    <label for="id_institucion">Institución</label>
                    <select id="id_institucion" name="id_institucion" required>
                        <option value="" disabled selected>Selecciona tu institución</option>
                        @foreach ($instituciones as $institucion)
                            <option value="{{ $institucion->id_institucion }}">{{ $institucion->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Crear cuenta</button>
            </form>

            <p class="auth-switch">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
            </p>
        </div>
    </div>
</x-app-layout>