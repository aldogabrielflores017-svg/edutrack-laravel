<x-app-layout>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Crea tu cuenta en EduTrack</h2>

            @if ($errors->any())
                <div class="auth-error">{{ $errors->first() }}</div>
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

                <p style="font-size:0.85em;color:#666;margin:-4px 0 4px;">
                    Tu correo institucional se generará automáticamente con el dominio @edutrack.edu.bo
                </p>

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
                    <label for="departamento">Departamento</label>
                    <select id="departamento" name="departamento" required>
                        <option value="" disabled selected>Selecciona tu departamento</option>
                        @foreach(['La Paz','Cochabamba','Santa Cruz','Oruro','Potosí','Sucre','Tarija','Beni','Pando'] as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label for="institucion">Institución</label>
                    <input type="text" id="institucion" name="institucion" list="lista" maxlength="100" value="{{ old('institucion') }}" placeholder="Busca o escribe tu institución" autocomplete="off" required>
                    <datalist id="lista"></datalist>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Crear cuenta</button>
            </form>

            <p class="auth-switch">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
            </p>
        </div>
    </div>

<script>
const instituciones = @json($instituciones);

document.getElementById('departamento').addEventListener('change', function () {
    const lista = document.getElementById('lista');
    lista.innerHTML = '';
    document.getElementById('institucion').value = '';
    instituciones.filter(i => i.departamento === this.value)
        .forEach(i => lista.appendChild(new Option(i.nombre, i.nombre)));
});
</script>
</x-app-layout>