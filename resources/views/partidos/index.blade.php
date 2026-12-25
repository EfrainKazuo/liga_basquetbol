@extends('layouts.app')

@section('title', 'Partidos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Partidos</h3>
    <a href="{{ route('partidos.create') }}" class="btn btn-primary">+ Nuevo partido</a>
</div>

<ul class="nav nav-tabs liga-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-proximos" type="button" role="tab">
            Próximos encuentros <span class="badge bg-secondary ms-1">{{ $contadores['proximos'] }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-en-juego" type="button" role="tab">
            En juego <span class="badge bg-danger ms-1">{{ $contadores['en_juego'] }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-finalizados" type="button" role="tab">
            Resultados pasados <span class="badge bg-success ms-1">{{ $contadores['finalizados'] }}</span>
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-proximos" role="tabpanel">
        @include('partidos._tabla', [
            'partidos' => $proximos,
            'titulo' => 'Próximos encuentros',
            'modo' => 'programado',
            'permitirEliminar' => true,
            'mensajeVacio' => 'No hay próximos encuentros programados.',
        ])
    </div>
    <div class="tab-pane fade" id="tab-en-juego" role="tabpanel">
        @include('partidos._tabla', [
            'partidos' => $enJuego,
            'titulo' => '● En juego (en vivo)',
            'headerClass' => 'text-danger',
            'modo' => 'en_juego',
            'mensajeVacio' => 'No hay partidos en juego en este momento.',
        ])
    </div>
    <div class="tab-pane fade" id="tab-finalizados" role="tabpanel">
        @include('partidos._tabla', [
            'partidos' => $finalizados,
            'titulo' => 'Resultados pasados',
            'modo' => 'finalizado',
            'mensajeVacio' => 'Aún no hay resultados pasados registrados.',
        ])
    </div>
</div>
@endsection