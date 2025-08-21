@extends('layouts.app')

@section('title', $semillero->nombre)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $semillero->nombre }}</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información del Semillero</h5>
            </div>
            <div class="card-body">
                <p><strong>Descripción:</strong> {{ $semillero->descripcion }}</p>
                <p><strong>Director:</strong> {{ $semillero->director->name }}</p>
                <p><strong>Fecha de creación:</strong> {{ $semillero->created_at->format('d/m/Y') }}</p>
                <p><strong>Total de integrantes:</strong> {{ $semillero->integrantes->count() }}</p>
                <p><strong>Integrantes activos:</strong> {{ $semillero->integrantes->where('activo', true)->count() }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Proyectos del Semillero</h5>
            </div>
            <div class="card-body">
                @if($semillero->proyectos->count() > 0)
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
                            @foreach($semillero->proyectos as $proyecto)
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
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info">
                    Este semillero no tiene proyectos registrados.
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Integrantes Activos</h5>
            </div>
            <div class="card-body">
                @if($semillero->integrantes->where('activo', true)->count() > 0)
                <div class="list-group">
                    @foreach($semillero->integrantes->where('activo', true) as $integrante)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $integrante->usuario->name }}</h6>
                                <small class="text-muted">{{ $integrante->usuario->email }}</small>
                            </div>
                            <span class="badge bg-success">Activo</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="alert alert-info">
                    No hay integrantes activos en este semillero.
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Mi Información en el Semillero</h5>
            </div>
            <div class="card-body">
                @if($miIntegrante)
                <div class="mb-3">
                    <strong>Fecha de ingreso:</strong>
                    <p class="text-muted">{{ $miIntegrante->fecha_ingreso->format('d/m/Y') }}</p>
                </div>
                <div class="mb-3">
                    <strong>Estado:</strong>
                    <p class="text-muted">
                        <span class="badge bg-{{ $miIntegrante->activo ? 'success' : 'secondary' }}">
                            {{ $miIntegrante->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </p>
                </div>
                @if($miIntegrante->fecha_retiro)
                <div class="mb-3">
                    <strong>Fecha de retiro:</strong>
                    <p class="text-muted">{{ $miIntegrante->fecha_retiro->format('d/m/Y') }}</p>
                </div>
                @endif
                @else
                <div class="alert alert-warning">
                    No perteneces a este semillero.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection