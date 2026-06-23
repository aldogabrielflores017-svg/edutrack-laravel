<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Reportes Académicos</h1>
    </div>

    <div class="stats-grid" style="margin-bottom:2rem;">
        <div class="stat-card">
            <div class="stat-number">{{ $resumen['total_estudiantes'] }}</div>
            <div class="stat-label">Estudiantes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $resumen['total_docentes'] }}</div>
            <div class="stat-label">Docentes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $resumen['total_entregas'] }}</div>
            <div class="stat-label">Total de entregas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $resumen['total_tareas'] }}</div>
            <div class="stat-label">Tareas publicadas</div>
        </div>
    </div>

    <h2 style="margin-bottom:0.5rem;">Notas por estudiante</h2>
    <table class="edu-table" style="margin-bottom:2rem;">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Parcial 1 (35%)</th>
                <th>Parcial 2 (35%)</th>
                <th>Parcial 3 (30%)</th>
                <th>Promedio final</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notas_estudiantes as $n)
            <tr>
                <td>{{ $n['nombre'] }}</td>
                <td>{{ $n['parcial1'] ?? '—' }}</td>
                <td>{{ $n['parcial2'] ?? '—' }}</td>
                <td>{{ $n['parcial3'] ?? '—' }}</td>
                <td><strong>{{ $n['promedio'] ?? '—' }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="margin-bottom:0.5rem;">Asistencias por estudiante</h2>
    <table class="edu-table" style="margin-bottom:2rem;">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th style="background:#1a5c2a;color:#fff;">✓ Presentes</th>
                <th style="background:#7a1a1a;color:#fff;">✗ Ausentes</th>
                <th style="background:#7a5a1a;color:#fff;">⚠ Con permiso</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asistencias_estudiantes as $a)
            <tr>
                <td>{{ $a['nombre'] }}</td>
                <td style="color:#155724;font-weight:600;">{{ $a['presentes'] ?: '—' }}</td>
                <td style="color:#a94442;font-weight:600;">{{ $a['ausentes'] ?: '—' }}</td>
                <td style="color:#8a6d3b;font-weight:600;">{{ $a['con_permiso'] ?: '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="margin-bottom:0.5rem;">Entregas de tareas</h2>
    <table class="edu-table" style="margin-bottom:2rem;">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Tarea</th>
                <th>Materia</th>
                <th>Fecha entrega</th>
                <th>Estado</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resumen['tareas_detalle'] as $tarea)
                @foreach($resumen['estudiantes_lista'] as $est)
                    @php
                        $entrega = $entregas->first(function($e) use ($tarea, $est) {
                            return $e->id_tarea == $tarea->id_tarea && $e->id_usuario == $est->id_usuario;
                        });
                        $nota = \App\Models\Calificacion::where('id_estudiante', $est->id_usuario)
                            ->where('id_materia', $tarea->id_materia)
                            ->orderByDesc('parcial')
                            ->value('nota');
                    @endphp
                    <tr>
                        <td>{{ $est->nombre }} {{ $est->apellido }}</td>
                        <td>{{ $tarea->titulo }}</td>
                        <td>{{ $tarea->materia->nombre }}</td>
                        <td>{{ $entrega ? $entrega->fecha_entrega : '—' }}</td>
                        <td>
                            @if($entrega)
                                @if($entrega->estado == 'entregado')
                                    <span style="color:#155724;font-weight:600;">✓ Entregado</span>
                                @else
                                    <span style="color:#a94442;font-weight:600;">⚠ Tarde</span>
                                @endif
                            @else
                                <span style="color:#999;">✗ Sin entregar</span>
                            @endif
                        </td>
                        <td>{{ $nota ?? '—' }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>