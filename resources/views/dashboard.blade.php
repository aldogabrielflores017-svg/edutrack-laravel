<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Bienvenido, {{ $usuario->nombre }} {{ $usuario->apellido }}</h1>
        <span class="role-badge">{{ ucfirst($usuario->rol) }}</span>
    </div>

    <div class="stats-grid">
        <a href="{{ route('calificaciones.index') }}" class="stat-card stat-link">
            <div class="stat-number">{{ $stats['total_calificaciones'] }}</div>
            <div class="stat-label">Calificaciones</div>
        </a>
        <a href="{{ route('tareas.index') }}" class="stat-card stat-link">
            <div class="stat-number">{{ $stats['total_tareas'] }}</div>
            <div class="stat-label">Tareas</div>
        </a>
        <a href="{{ route('asistencias.index') }}" class="stat-card stat-link">
            <div class="stat-number">{{ $stats['total_asistencias'] }}</div>
            <div class="stat-label">Asistencias</div>
        </a>
        <a href="{{ route('horario.index') }}" class="stat-card stat-link">
            <div class="stat-number">📅</div>
            <div class="stat-label">Mi Horario</div>
        </a>
        @if($usuario->rol === 'administrador')
        <a href="{{ route('materias.index') }}" class="stat-card stat-link">
            <div class="stat-number">📚</div>
            <div class="stat-label">Materias</div>
        </a>
        <a href="{{ route('usuarios.index') }}" class="stat-card stat-link">
            <div class="stat-number">{{ $stats['total_usuarios'] }}</div>
            <div class="stat-label">Usuarios registrados</div>
        </a>
        <a href="{{ route('inscripciones.index') }}" class="stat-card stat-link">
            <div class="stat-number">📋</div>
            <div class="stat-label">Inscripciones</div>
        </a>
        <a href="{{ route('reportes.index') }}" class="stat-card stat-link">
            <div class="stat-number">📊</div>
            <div class="stat-label">Reportes</div>
        </a>
        @else
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_usuarios'] }}</div>
            <div class="stat-label">Usuarios registrados</div>
        </div>
        @endif
    </div>
</div>
</x-app-layout>