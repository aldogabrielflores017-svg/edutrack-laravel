<x-app-layout>
<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>Horario</h1>
    </div>

    <p><strong>Nombre:</strong> {{ $usuario->nombre }} {{ $usuario->apellido }}</p>

    @if(count($horas) == 0)
        <p>Todavía no hay horario configurado para tu institución.</p>
    @else
    <table class="edu-table">
        <thead>
            <tr>
                <th>Hora</th>
                @foreach($dias as $dia)
                    <th>{{ $dia }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($horas as $hora)
            <tr>
                <td><strong>{{ $hora }}</strong></td>
                @foreach($dias as $dia)
                    <td style="text-align:center;">
                        @if($grid[$hora][$dia])
                            <strong>{{ $grid[$hora][$dia]->nombre }}</strong><br>
                            <span style="font-size:0.8em;color:#666;">{{ $grid[$hora][$dia]->aula }}</span>
                        @endif
                    </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <br>
    <a href="{{ route('dashboard') }}">← Volver al panel</a>
</div>
</x-app-layout>