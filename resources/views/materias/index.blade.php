<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header"><h1>Materias</h1></div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('materias.store') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
        @csrf
        <input name="nombre" placeholder="Materia" required style="padding:10px;">
        <select name="id_docente" required style="padding:10px;">
            <option value="">Docente</option>
            @foreach($docentes as $d)
                <option value="{{ $d->id_usuario }}">{{ $d->nombre }} {{ $d->apellido }}</option>
            @endforeach
        </select>
        <select name="dia" required style="padding:10px;">
            @foreach(['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'] as $dia)
                <option>{{ $dia }}</option>
            @endforeach
        </select>
        <input type="time" name="hora_inicio" required style="padding:10px;">
        <input type="time" name="hora_fin" required style="padding:10px;">
        <input name="aula" placeholder="Aula" required style="padding:10px;">
        <button class="btn btn-primary">Crear</button>
    </form>

    <table class="edu-table">
        <thead><tr><th>Materia</th><th>Docente</th><th>Día</th><th>Hora</th><th>Aula</th><th>Parciales</th></tr></thead>
        <tbody>
            @foreach($materias as $m)
            <tr>
                <td>{{ $m->nombre }}</td>
                <td>{{ $m->docente?->nombre }} {{ $m->docente?->apellido }}</td>
                <td>{{ $m->dia }}</td>
                <td>{{ substr($m->hora_inicio, 0, 5) }} - {{ substr($m->hora_fin, 0, 5) }}</td>
                <td>{{ $m->aula }}</td>
                <td>
                    @if($m->cerrado_hasta > 0)
                        <div>Cerrado hasta P{{ $m->cerrado_hasta }}</div>
                        @if($m->puedeReabrir())
                            <form method="POST" action="{{ route('materias.reabrir', $m->id_materia) }}">
                                @csrf
                                <button class="btn-edit" onclick="return confirm('¿Reabrir este parcial?')">Reabrir P{{ $m->cerrado_hasta }}</button>
                            </form>
                        @else
                            <small style="color:#a94442;">Plazo para reabrir vencido</small>
                        @endif
                    @endif
                    @if($m->cerrado_hasta < 3)
                        <form method="POST" action="{{ route('materias.cerrar', $m->id_materia) }}">
                            @csrf
                            <button class="btn-delete" onclick="return confirm('¿Cerrar este parcial?')">Cerrar P{{ $m->cerrado_hasta + 1 }}</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br><a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>