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
                    <select id="departamento" required>
                        <option value="" disabled selected>Selecciona tu departamento</option>
                        <option value="La Paz">La Paz</option>
                        <option value="Cochabamba">Cochabamba</option>
                        <option value="Santa Cruz">Santa Cruz</option>
                        <option value="Oruro">Oruro</option>
                        <option value="Potosí">Potosí</option>
                        <option value="Sucre">Sucre</option>
                        <option value="Tarija">Tarija</option>
                        <option value="Beni">Beni</option>
                        <option value="Pando">Pando</option>
                    </select>
                </div>

                <div class="form-row" id="fila_institucion" style="display:none;">
                    <label>Institución</label>
                    <input type="text" id="buscar_institucion" placeholder="Escribe el nombre de tu institución..." autocomplete="off">
                    <input type="hidden" name="id_institucion" id="id_institucion_hidden">
                    <div id="sugerencias" style="border:1px solid #c8d0e0;border-radius:7px;background:#fff;display:none;max-height:180px;overflow-y:auto;margin-top:4px;"></div>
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

const selectDepto = document.getElementById('departamento');
const filaInstitucion = document.getElementById('fila_institucion');
const input = document.getElementById('buscar_institucion');
const hidden = document.getElementById('id_institucion_hidden');
const sugerencias = document.getElementById('sugerencias');

selectDepto.addEventListener('change', function() {
    const depto = this.value;
    filaInstitucion.style.display = 'flex';
    input.value = '';
    hidden.value = '';
    sugerencias.style.display = 'none';

    input.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        sugerencias.innerHTML = '';
        hidden.value = '';
        if (q.length < 1) { sugerencias.style.display = 'none'; return; }
        const filtradas = instituciones.filter(i =>
            i.departamento === depto && i.nombre.toLowerCase().includes(q)
        );
        if (filtradas.length === 0) { sugerencias.style.display = 'none'; return; }
        filtradas.forEach(i => {
            const div = document.createElement('div');
            div.textContent = i.nombre;
            div.style.cssText = 'padding:10px 14px;cursor:pointer;font-size:0.95rem;';
            div.addEventListener('mouseenter', () => div.style.background = '#f0f4ff');
            div.addEventListener('mouseleave', () => div.style.background = '');
            div.addEventListener('click', () => {
                input.value = i.nombre;
                hidden.value = i.id_institucion;
                sugerencias.style.display = 'none';
            });
            sugerencias.appendChild(div);
        });
        sugerencias.style.display = 'block';
    });
});

document.addEventListener('click', function(e) {
    if (!input.contains(e.target) && !sugerencias.contains(e.target)) {
        sugerencias.style.display = 'none';
    }
});
</script>
</x-app-layout>