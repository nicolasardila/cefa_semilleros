@extends('layouts.app')

@section('title', 'Eventos Institucionales')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Eventos Institucionales</h1>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Próximos Eventos</h5>
            </div>
            <div class="card-body">
                @if($eventos->where('fecha_inicio', '>=', now())->count() > 0)
                @foreach($eventos->where('fecha_inicio', '>=', now())->sortBy('fecha_inicio') as $evento)
                <div class="calendar-event mb-3 p-3 rounded">
                    <h6 class="mb-1">{{ $evento->titulo }}</h6>
                    <p class="mb-2 text-muted">{{ $evento->descripcion }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar-day me-1"></i>
                            {{ $evento->fecha_inicio->format('d/m/Y') }}
                            @if($evento->fecha_fin != $evento->fecha_inicio)
                            - {{ $evento->fecha_fin->format('d/m/Y') }}
                            @endif
                        </small>
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>
                            {{ $evento->usuario->name }}
                        </small>
                    </div>
                </div>
                @endforeach
                @else
                <div class="alert alert-info">
                    No hay eventos próximos programados.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.calendar-event {
    background-color: #f8f9fa;
    border-left: 4px solid #0d6efd;
    transition: transform 0.2s;
}
.calendar-event:hover {
    transform: translateX(5px);
}
</style>
@endsection