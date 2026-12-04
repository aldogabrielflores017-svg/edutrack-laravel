<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Gestión de Usuarios</h1>
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">+ Nuevo usuario</a>
    </div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <input type="text" id="buscador" placeholder="Buscar por nombre, apellido o correo" style="padding:10px;width:100%;max-width:400px;">

    @foreach(['Estudiantes' => $estudiantes, 'Docentes' => $docentes] as $titulo => $lista)
    <h2 style="margin-top:1.5rem;margin-bottom:0.5rem;">{{ $titulo }}</h2>
    <table class="edu-table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lista as $u)
            <tr class="fila-usuario" data-texto="{{ $u->nombre }} {{ $u->apellido }} {{ $u->email }}">
                <td>{{ $u->nombre }}</td>
                <td>{{ $u->apellido }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <a href="{{ route('usuarios.edit', $u->id_usuario) }}" class="btn-edit">Editar</a>
                    <form method="POST" action="{{ route('usuarios.destroy', $u->id_usuario) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>

<script>
    // Ignora mayúsculas y tildes al buscar
    const limpiar = t => t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    document.getElementById('buscador').addEventListener('input', function () {
        const buscado = limpiar(this.value.trim());
        document.querySelectorAll('.fila-usuario').forEach(fila => {
            fila.style.display = limpiar(fila.dataset.texto).includes(buscado) ? '' : 'none';
        });
    });
</script>
</x-app-layout>