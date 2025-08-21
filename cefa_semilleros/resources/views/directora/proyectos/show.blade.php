@extends('layouts.app')

@section('title', $proyecto->nombre)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $proyecto->nombre }}</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información del Proyecto</h5>
            </div>
            <div class="card-body">
                <p><strong>Descripción:</strong> {{ $proyecto->descripcion }}</p>
                <p><strong>Semillero:</strong> {{ $proyecto->semillero->nombre }}</p>
                <p><strong>Director:</strong> {{ $proyecto->director->name }} ({{ $proyecto->director->email }})</p>
                <p><strong>Fecha de creación:</strong> {{ $proyecto->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Historial de Fases</h5>
            </div>
            <div class="card-body">
                @if($proyecto->fases->count() > 0)
                <div class="timeline">
                    @foreach($proyecto->fases->sortBy('fecha_inicio') as $fase)
                    <div class="timeline-item {{ $fase->fase == $proyecto->faseActual()->fase ? 'active' : '' }}">
                        <div class="timeline-marker">
                            <i class="fas fa-{{
                                ['propuesta' => 'lightbulb',
                                 'analisis' => 'search',
                                 'diseno' => 'pencil-ruler',
                                 'desarrollo' => 'code',
                                 'prueba' => 'check-circle',
                                 'implantacion' => 'rocket'
                                ][$fase->fase] ?? 'circle'
                            }}"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="text-uppercase">{{ ucfirst($fase->fase) }}</h6>
                            <p class="text-muted mb-1">
                                <small>
                                    {{ $fase->fecha_inicio->format('d/m/Y') }}
                                    @if($fase->fecha_fin)
                                    - {{ $fase->fecha_fin->format('d/m/Y') }}
                                    @endif
                                </small>
                            </p>
                            @if($fase->observaciones)
                            <p class="mb-0">{{ $fase->observaciones }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="alert alert-info">
                    Este proyecto no tiene fases registradas.
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Estado Actual</h5>
            </div>
            <div class="card-body text-center">
                @if($proyecto->faseActual())
                <div class="mb-3">
                    <span class="badge bg-{{
                        ['propuesta' => 'secondary', 'analisis' => 'info', 'diseno' => 'primary',
                         'desarrollo' => 'warning', 'prueba' => 'success', 'implantacion' => 'dark']
                        [$proyecto->faseActual()->fase] ?? 'secondary'
                    }} p-3 fs-6">
                        {{ ucfirst($proyecto->faseActual()->fase) }}
                    </span>
                </div>
                
                <div class="progress mb-3" style="height: 12px;">
                    @php
                        $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];
                        $faseIndex = array_search($proyecto->faseActual()->fase, $fases);
                        $progress = (($faseIndex + 1) / count($fases)) * 100;
                    @endphp
                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%">
                        {{ round($progress) }}%
                    </div>
                </div>
                
                <p class="text-muted">
                    <small>
                        Iniciado: {{ $proyecto->faseActual()->fecha_inicio->format('d/m/Y') }}<br>
                        @if($proyecto->faseActual()->fecha_fin)
                        Finalizado: {{ $proyecto->faseActual()->fecha_fin->format('d/m/Y') }}
                        @endif
                    </small>
                </p>
                @else
                <div class="alert alert-warning">
                    Este proyecto no tiene fases registradas.
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Duración total:</strong>
                    <span class="float-end">
                        {{ $proyecto->created_at->diffInDays(now()) }} días
                    </span>
                </div>
                <div class="mb-2">
                    <strong>Total de fases:</strong>
                    <span class="float-end">{{ $proyecto->fases->count() }}</span>
                </div>
                <div class="mb-2">
                    <strong>Fase actual:</strong>
                    <span class="float-end">
                        @if($proyecto->faseActual())
                        {{ ucfirst($proyecto->faseActual()->fase) }}
                        @else
                        Sin fase
                        @endif
                    </span>
                </div>
                <div class="mb-2">
                    <strong>Completado:</strong>
                    <span class="float-end">
                        @if($proyecto->faseActual())
                        @php
                            $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];
                            $faseIndex = array_search($proyecto->faseActual()->fase, $fases);
                            $progress = (($faseIndex + 1) / count($fases)) * 100;
                        @endphp
                        {{ round($progress) }}%
                        @else
                        0%
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 3rem;
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-item.active .timeline-marker {
    background-color: #0d6efd;
    color: white;
}

.timeline-marker {
    position: absolute;
    left: -3rem;
    top: 0;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 50%;
    background-color: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}

.timeline-content {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.375rem;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: -1.75rem;
    top: 2.5rem;
    bottom: -2rem;
    width: 2px;
    background-color: #dee2e6;
}
</style>
@endsection