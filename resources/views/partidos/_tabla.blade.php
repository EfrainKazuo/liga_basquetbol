<div class="card shadow-sm mb-4">
    <div class="card-header {{ $headerClass ?? '' }}">
        {{ $titulo }} ({{ $partidos->count() }})
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Fecha / Hora</th>
                    <th class="text-end">Local</th>
                    <th class="text-center">{{ $modo === 'programado' ? 'VS' : 'Marcador' }}</th>
                    <th>Visitante</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($partidos as $partido)
                    <tr>
                        <td>{{ $partido->fecha->format($modo === 'finalizado' ? 'd/m/Y' : 'd/m/Y H:i') }}</td>
                        <td class="text-end">{{ optional($partido->local)->nombre ?? 'Equipo local' }}</td>
                        <td class="text-center">
                            @if ($modo === 'programado')
                                <span class="text-muted">vs</span>
                            @else
                                <strong>{{ $partido->puntos_local ?? 0 }} - {{ $partido->puntos_visitante ?? 0 }}</strong>
                            @endif
                        </td>
                        <td>{{ optional($partido->visitante)->nombre ?? 'Equipo visitante' }}</td>
                        <td>
                            @if ($modo === 'en_juego')
                                <span class="badge bg-danger">EN VIVO</span>
                            @elseif ($modo === 'finalizado')
                                <span class="badge bg-success">FINALIZADO</span>
                            @else
                                <span class="badge bg-warning text-dark">PROGRAMADO</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('partidos.edit', $partido) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            @if ($permitirEliminar ?? false)
                                <form method="POST" action="{{ route('partidos.destroy', $partido) }}" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este partido?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            {{ $mensajeVacio ?? 'No hay partidos para mostrar.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>