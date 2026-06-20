<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Bienvenido, {{ $usuario->nombre }} {{ $usuario->apellido }}</h1>
        <span class="role-badge">{{ ucfirst($usuario->rol) }}</span>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_usuarios'] }}</div>
            <div class="stat-label">Usuarios registrados</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_calificaciones'] }}</div>
            <div class="stat-label">Calificaciones</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_asistencias'] }}</div>
            <div class="stat-label">Registros de asistencia</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total_tareas'] }}</div>
            <div class="stat-label">Tareas publicadas</div>
        </div>
    </div>

    <div class="dashboard-nav">
        <a href="{{ route('calificaciones.index') }}" class="dash-btn">Ver Calificaciones</a>
        <a href="{{ route('tareas.index') }}" class="dash-btn">Ver Tareas</a>
    </div>
</div>
</x-app-layout>