<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Tareas</h1>
        @if(auth()->user()->rol != 'estudiante')
        <a href="{{ route('tareas.create') }}" class="btn btn-primary">+ Nueva tarea</a>
        @endif
    </div>

    @if(session('success'))
        <div class="auth-error" style="background:#d4edda;color:#155724;border-color:#c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="auth-error">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route('tareas.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por título" style="padding:10px;">
        <input type="date" name="fecha" value="{{ request('fecha') }}" style="padding:10px;">
        <select name="materia" style="padding:10px;">
            <option value="">Todas las materias</option>
            @foreach($materias as $m)
            <option value="{{ $m->id_materia }}" @selected(request('materia') == $m->id_materia)>{{ $m->nombre }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Buscar</button>
        <a href="{{ route('tareas.index') }}" class="btn-edit">Limpiar</a>
    </form>

    <table class="edu-table">
        <thead>
            <tr>
                <th>Título</th>
                <th>Materia</th>
                <th>Descripción</th>
                <th>Fecha límite</th>
                @if(auth()->user()->rol == 'estudiante')
                <th>Mi entrega</th>
                @else
                <th>Entregas</th>
                <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($tareas as $t)
            @php
                $cerrada = now('America/La_Paz')->gt(\Carbon\Carbon::parse(substr($t->fecha_limite, 0, 10) . ' ' . $t->hora_cierre, 'America/La_Paz'));
            @endphp
            <tr>
                <td>{{ $t->titulo }}</td>
                <td>{{ $t->materia->nombre }}</td>
                <td>{{ $t->descripcion }}</td>
                <td>{{ $t->fecha_limite }}<br><small>Cierra: {{ substr($t->hora_cierre, 0, 5) }}</small></td>

                @if(auth()->user()->rol == 'estudiante')
                <td>
                    @if(isset($entregasPorTarea[$t->id_tarea]))
                        @php $entrega = $entregasPorTarea[$t->id_tarea]; @endphp
                        <a href="{{ asset('storage/' . $entrega->archivo) }}" target="_blank">{{ $entrega->nombre_archivo }}</a>
                        <br>
                        <span style="font-size:0.85em;color:{{ $entrega->estado == 'tarde' ? '#a94442' : '#155724' }};">
                            {{ ucfirst($entrega->estado) }}
                        </span>
                        <br>
                        <strong>Nota: {{ $entrega->nota ?? 'sin calificar' }}</strong>
                        @if($entrega->nota === null && !$cerrada)
                        <form method="POST" action="{{ route('entregas.destroy', $t->id_tarea) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('¿Quitar entrega?')">Quitar</button>
                        </form>
                        @endif
                    @elseif($cerrada)
                        <strong style="color:#a94442;">🔒 Tarea cerrada</strong>
                    @else
                        <form method="POST" action="{{ route('entregas.store', $t->id_tarea) }}" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="archivo" required style="font-size:0.85em;">
                            <button type="submit" class="btn-edit">Subir</button>
                        </form>
                    @endif
                </td>
                @else
                <td>
                    @if(isset($todasEntregas[$t->id_tarea]))
                        @foreach($todasEntregas[$t->id_tarea] as $entrega)
                            <div style="font-size:0.85em;margin-bottom:8px;">
                                {{ $entrega->estudiante->nombre }} {{ $entrega->estudiante->apellido }} —
                                <a href="{{ asset('storage/' . $entrega->archivo) }}" target="_blank">ver archivo</a>
                                ({{ $entrega->estado }})
                                <form method="POST" action="{{ route('entregas.calificar', [$t->id_tarea, $entrega->id_estudiante]) }}" style="display:flex;gap:5px;">
                                    @csrf
                                    <input type="number" name="nota" min="0" max="100" value="{{ $entrega->nota }}" placeholder="Nota" required style="width:80px;padding:5px;">
                                    <button type="submit" class="btn-edit">Guardar</button>
                                </form>
                            </div>
                        @endforeach
                    @else
                        <span style="font-size:0.85em;color:#999;">Sin entregas todavía</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('tareas.edit', $t->id_tarea) }}" class="btn-edit">Editar</a>
                    <form method="POST" action="{{ route('tareas.destroy', $t->id_tarea) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($tareas->isEmpty())
        <p>No se encontraron tareas.</p>
    @endif

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>