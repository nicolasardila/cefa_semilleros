@extends('layouts.app')

@section('title', $proyecto->nombre)

@section('content')

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información del Proyecto</h5>
            </div>
            <div class="card-body">
                <p><strong>Descripción:</strong> {{ $proyecto->descripcion }}</p>
                <p><strong>Semillero:</strong> {{ $proyecto->semillero->nombre }}</p>
                <p><strong>Director:</strong> {{ $proyecto->director->name }}</p>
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
                            <i class="fas fa-{{ [
                                'propuesta' => 'lightbulb',
                                'analisis' => 'search',
                                'diseno' => 'pencil-ruler',
                                'desarrollo' => 'code',
                                'prueba' => 'check-circle',
                                'implantacion' => 'rocket'
                            ][$fase->fase] }}"></i>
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
                <h5>Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="openModal('editProyectoModal')">
                        <i class="fas fa-edit me-2"></i> Editar Proyecto
                    </button>
                    @if($proyecto->faseActual() && $proyecto->faseActual()->fase != 'implantacion')
                    <button class="btn btn-outline-success" onclick="openModal('avanzarFaseModal')">
                        <i class="fas fa-arrow-right me-2"></i> Avanzar Fase
                    </button>
                    @endif
                    <button class="btn btn-outline-danger" onclick="openModal('deleteProyectoModal')">
                        <i class="fas fa-trash me-2"></i> Eliminar Proyecto
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Proyecto -->
<div class="modal fade" id="editProyectoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('proyectos.update', $proyecto) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="{{ $proyecto->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" 
                                  rows="3" required>{{ $proyecto->descripcion }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="semillero_id" class="form-label">Semillero</label>
                        <select class="form-select" id="semillero_id" name="semillero_id" required>
                            @foreach($semilleros as $semillero)
                            <option value="{{ $semillero->id }}" {{ $proyecto->semillero_id == $semillero->id ? 'selected' : '' }}>
                                {{ $semillero->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Avanzar Fase -->
<div class="modal fade" id="avanzarFaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Avanzar Fase del Proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('proyectos.avanzar-fase', $proyecto) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Proyecto: <strong>{{ $proyecto->nombre }}</strong></p>
                    <p>Fase actual: <strong>{{ $proyecto->faseActual() ? ucfirst($proyecto->faseActual()->fase) : 'Sin fase' }}</strong></p>
                    
                    <div class="mb-3">
                        <label for="observaciones_actual" class="form-label">Observaciones fase actual:</label>
                        <textarea class="form-control" id="observaciones_actual" 
                                  name="observaciones_actual" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observaciones_nueva" class="form-label">Observaciones nueva fase:</label>
                        <textarea class="form-control" id="observaciones_nueva" 
                                  name="observaciones_nueva" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Avanzar Fase</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Eliminar Proyecto -->
<div class="modal fade" id="deleteProyectoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar el proyecto <strong>{{ $proyecto->nombre }}</strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer y se eliminarán todas las fases asociadas.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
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