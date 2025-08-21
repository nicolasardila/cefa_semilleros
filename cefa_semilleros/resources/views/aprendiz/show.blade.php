@extends('layouts.app')

@section('title', 'Mi Información')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mi Información</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Datos Personales</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Nombre:</strong>
                    <p class="text-muted">{{ auth()->user()->name }}</p>
                </div>
                <div class="mb-3">
                    <strong>Email:</strong>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                </div>
                <div class="mb-3">
                    <strong>Rol:</strong>
                    <p class="text-muted">
                        <span class="badge bg-success">Aprendiz</span>
                    </p>
                </div>
                <div class="mb-3">
                    <strong>Fecha de registro:</strong>
                    <p class="text-muted">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información del Semillero</h5>
            </div>
            <div class="card-body">
                @if($integrante && $integrante->activo)
                <div class="mb-3">
                    <strong>Semillero:</strong>
                    <p class="text-muted">{{ $integrante->semillero->nombre }}</p>
                </div>
                <div class="mb-3">
                    <strong>Director:</strong>
                    <p class="text-muted">{{ $integrante->semillero->director->name }}</p>
                </div>
                <div class="mb-3">
                    <strong>Fecha de ingreso:</strong>
                    <p class="text-muted">{{ $integrante->fecha_ingreso->format('d/m/Y') }}</p>
                </div>
                <div class="mb-3">
                    <strong>Estado:</strong>
                    <p class="text-muted">
                        <span class="badge bg-success">Activo</span>
                    </p>
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No estás asignado a ningún semillero activo.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($integrante && $integrante->activo)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Proyectos del Semillero</h5>
            </div>
            <div class="card-body">
                @if($proyectos->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Fase Actual</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->nombre }}</td>
                                <td>{{ Str::limit($proyecto->descripcion, 50) }}</td>
                                <td>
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
                                </td>
                                <td>
                                    <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info">
                    El semillero no tiene proyectos registrados.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection