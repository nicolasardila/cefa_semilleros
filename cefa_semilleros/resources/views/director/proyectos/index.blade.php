@extends('layouts.app')

@section('title', 'Mis Proyectos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mis Proyectos</h1>
    <button class="btn btn-primary" onclick="openModal('createProyectoModal')">
        <i class="fas fa-plus me-1"></i> Nuevo Proyecto
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    @forelse($proyectos as $proyecto)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $proyecto->nombre }}</h5>
                <p class="card-text text-muted">{{ Str::limit($proyecto->descripcion, 100) }}</p>
                
                <div class="mb-3">
                    <strong>Semillero:</strong> {{ $proyecto->semillero->nombre }}
                </div>
                
                <div class="mb-3">
                    <strong>Fase Actual:</strong>
                    @if($proyecto->faseActual())
                    <span class="badge bg-{{ [
                        'propuesta' => 'secondary',
                        'analisis' => 'info',
                        'diseno' => 'primary',
                        'desarrollo' => 'warning',
                        'prueba' => 'success',
                        'implantacion' => 'dark'
                    ][$proyecto->faseActual()->fase] ?? 'secondary' }}">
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
            </div>
            <div class="card-footer bg-transparent">
                <div class="btn-group w-100">
                    <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-warning" onclick="openModal('editProyectoModal{{ $proyecto->id }}')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteProyectoModal{{ $proyecto->id }}')">
                        <i class="fas fa-trash"></i>
                    </button>
                    @if($proyecto->faseActual() && $proyecto->faseActual()->fase != 'implantacion')
                    <button class="btn btn-sm btn-outline-success" onclick="openModal('avanzarFaseModal{{ $proyecto->id }}')">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Proyecto -->
    <div class="modal fade" id="editProyectoModal{{ $proyecto->id }}" tabindex="-1" aria-hidden="true">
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
                            <label for="nombre{{ $proyecto->id }}" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre{{ $proyecto->id }}" name="nombre" 
                                   value="{{ $proyecto->nombre }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion{{ $proyecto->id }}" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion{{ $proyecto->id }}" name="descripcion" 
                                      rows="3" required>{{ $proyecto->descripcion }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="semillero_id{{ $proyecto->id }}" class="form-label">Semillero</label>
                            <select class="form-select" id="semillero_id{{ $proyecto->id }}" name="semillero_id" required>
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

    <!-- Modal Eliminar Proyecto -->
    <div class="modal fade" id="deleteProyectoModal{{ $proyecto->id }}" tabindex="-1" aria-hidden="true">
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

    <!-- Modal Avanzar Fase -->
    <div class="modal fade" id="avanzarFaseModal{{ $proyecto->id }}" tabindex="-1" aria-hidden="true">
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
                            <label for="observaciones_actual{{ $proyecto->id }}" class="form-label">Observaciones fase actual:</label>
                            <textarea class="form-control" id="observaciones_actual{{ $proyecto->id }}" 
                                      name="observaciones_actual" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="observaciones_nueva{{ $proyecto->id }}" class="form-label">Observaciones nueva fase:</label>
                            <textarea class="form-control" id="observaciones_nueva{{ $proyecto->id }}" 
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
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>No tienes proyectos registrados.
        </div>
    </div>
    @endforelse
</div>

<!-- Modal Crear Proyecto -->
<div class="modal fade" id="createProyectoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('proyectos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="semillero_id" class="form-label">Semillero</label>
                        <select class="form-select" id="semillero_id" name="semillero_id" required>
                            <option value="">Seleccione un semillero</option>
                            @foreach($semilleros as $semillero)
                            <option value="{{ $semillero->id }}">{{ $semillero->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection