@extends('layouts.app')

@section('title', $semillero->nombre)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $semillero->nombre }}</h1>
    <div class="btn-group">
        <button class="btn btn-warning" onclick="openModal('editSemilleroModal')">
            <i class="fas fa-edit me-1"></i> Editar
        </button>
        <a href="{{ route('semilleros.integrantes.index', $semillero) }}" class="btn btn-info">
            <i class="fas fa-users me-1"></i> Gestionar Integrantes
        </a>
        <button class="btn btn-success" onclick="openModal('createProyectoModal')">
            <i class="fas fa-plus me-1"></i> Nuevo Proyecto
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información del Semillero</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Descripción:</strong></p>
                        <p class="text-muted">{{ $semillero->descripcion }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Director:</strong> {{ $semillero->director->name }}</p>
                        <p><strong>Fecha de creación:</strong> {{ $semillero->created_at->format('d/m/Y') }}</p>
                        <p><strong>Total de integrantes:</strong> {{ $semillero->integrantes->count() }}</p>
                        <p><strong>Integrantes activos:</strong> {{ $semillero->integrantes->where('activo', true)->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Proyectos del Semillero</h5>
                <span class="badge bg-primary">{{ $semillero->proyectos->count() }} proyectos</span>
            </div>
            <div class="card-body">
                @if($semillero->proyectos->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Fase Actual</th>
                                <th>Fecha Inicio</th>
                                <th>Progreso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($semillero->proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->nombre }}</td>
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
                                <td>{{ $proyecto->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @php
                                        $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];
                                        $faseIndex = $proyecto->faseActual() ? array_search($proyecto->faseActual()->fase, $fases) : -1;
                                        $progress = $faseIndex >= 0 ? (($faseIndex + 1) / count($fases)) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 8px; width: 100px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ round($progress) }}%</small>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($proyecto->faseActual() && $proyecto->faseActual()->fase != 'implantacion')
                                        <button class="btn btn-sm btn-success" onclick="openModal('avanzarFaseModal{{ $proyecto->id }}')">
                                            <i class="fas fa-arrow-right"></i>
                                        </button>
                                        @endif
                                        <button class="btn btn-sm btn-danger" onclick="openModal('deleteProyectoModal{{ $proyecto->id }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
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
                                                    <p class="text-danger">Esta acción no se puede deshacer.</p>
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
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>Este semillero no tiene proyectos registrados.
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Estadísticas del Semillero</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="stat-card">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h4>{{ $semillero->integrantes->count() }}</h4>
                            <small class="text-muted">Total Integrantes</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="stat-card">
                            <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                            <h4>{{ $semillero->integrantes->where('activo', true)->count() }}</h4>
                            <small class="text-muted">Integrantes Activos</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="stat-card">
                            <i class="fas fa-project-diagram fa-2x text-info mb-2"></i>
                            <h4>{{ $semillero->proyectos->count() }}</h4>
                            <small class="text-muted">Total Proyectos</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="stat-card">
                            <i class="fas fa-rocket fa-2x text-dark mb-2"></i>
                            <h4>{{ $semillero->proyectos->filter(function($proyecto) {
                                return $proyecto->faseActual() && $proyecto->faseActual()->fase == 'implantacion';
                            })->count() }}</h4>
                            <small class="text-muted">Proyectos Finalizados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Integrantes Activos</h5>
            </div>
            <div class="card-body">
                @if($semillero->integrantes->where('activo', true)->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($semillero->integrantes->where('activo', true)->take(5) as $integrante)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $integrante->usuario->name }}</h6>
                                <small class="text-muted">{{ $integrante->usuario->email }}</small>
                            </div>
                            <span class="badge bg-success">Activo</span>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-calendar-alt me-1"></i>
                            Ingreso: {{ $integrante->fecha_ingreso->format('d/m/Y') }}
                        </small>
                    </div>
                    @endforeach
                </div>
                @if($semillero->integrantes->where('activo', true)->count() > 5)
                <div class="text-center mt-2">
                    <a href="{{ route('semilleros.integrantes.index', $semillero) }}" class="btn btn-sm btn-outline-primary">
                        Ver todos los integrantes
                    </a>
                </div>
                @endif
                @else
                <div class="alert alert-info">
                    No hay integrantes activos en este semillero.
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
                    <a href="{{ route('semilleros.integrantes.index', $semillero) }}" class="btn btn-outline-primary">
                        <i class="fas fa-users me-2"></i> Gestionar Integrantes
                    </a>
                    <button class="btn btn-outline-success" onclick="openModal('createProyectoModal')">
                        <i class="fas fa-plus me-2"></i> Crear Proyecto
                    </button>
                    <button class="btn btn-outline-warning" onclick="openModal('editSemilleroModal')">
                        <i class="fas fa-edit me-2"></i> Editar Semillero
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Semillero -->
<div class="modal fade" id="editSemilleroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Semillero</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('semilleros.update', $semillero) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="{{ $semillero->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" 
                                  rows="3" required>{{ $semillero->descripcion }}</textarea>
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
                        <label for="nombre" class="form-label">Nombre del Proyecto</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                    </div>
                    <input type="hidden" name="semillero_id" value="{{ $semillero->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear Proyecto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.stat-card {
    padding: 1rem;
    border-radius: 0.5rem;
    background-color: #f8f9fa;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    background-color: #e9ecef;
}

.progress {
    background-color: #e9ecef;
}

.progress-bar {
    transition: width 0.3s ease;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #e9ecef;
}

.list-group-item:last-child {
    border-bottom: none;
}
</style>

@section('scripts')
<script>
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection
@endsection