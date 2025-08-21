@extends('layouts.app')

@section('title', 'Proyectos de mi Semillero')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Proyectos de mi Semillero</h1>
</div>

@if($proyectos->count() > 0)
<div class="row">
    @foreach($proyectos as $proyecto)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $proyecto->nombre }}</h5>
                <p class="card-text text-muted">{{ Str::limit($proyecto->descripcion, 100) }}</p>
                
                <div class="mb-3">
                    <strong>Fase Actual:</strong>
                    @if($proyecto->faseActual())
                    <span class="badge bg-{{
                        ['propuesta' => 'secondary', 'analisis' => 'info', 'diseno' => 'primary',
                         'desarrollo' => 'warning', 'prueba' => 'success', 'implantacion' => 'dark']
                        [$proyecto->faseActual()->fase] ?? 'secondary'
                    }}">
                        {{ ucfirst($proyecto->faseActual()->fase) }}
                    </span>
                    @else
                    <span class="badge bg-secondary">Sin fase</span>
                    @endif
                </div>
                
                <div class="progress mb-3" style="height: 8px;">
                    @php
                        $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];
                        $faseIndex = $proyecto->faseActual() ? array_search($proyecto->faseActual()->fase, $fases) : -1;
                        $progress = $faseIndex >= 0 ? (($faseIndex + 1) / count($fases)) * 100 : 0;
                    @endphp
                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%"></div>
                </div>
                
                <p class="text-muted mb-0">
                    <small>
                        <i class="fas fa-calendar me-1"></i>
                        Iniciado: {{ $proyecto->created_at->format('d/m/Y') }}
                    </small>
                </p>
            </div>
            <div class="card-footer bg-transparent">
                <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-primary w-100">
                    <i class="fas fa-eye me-1"></i> Ver Detalles
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="alert alert-info text-center">
    <i class="fas fa-info-circle me-2"></i>Tu semillero no tiene proyectos registrados.
</div>
@endif
@endsection