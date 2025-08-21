@extends('layouts.app')

@section('title', $semillero->nombre)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $semillero->nombre }}</h1>
    <div class="btn-group">
        <button class="btn btn-warning" onclick="openModal('editSemilleroModal')">
            <i class="fas fa-edit me-1"></i> Editar
        </button>
        <button class="btn btn-danger" onclick="openModal('deleteSemilleroModal')">
            <i class="fas fa-trash me-1"></i> Eliminar
        </button>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información del Semillero</h5>
            </div>
            <div class="card-body">
                <p><strong>Descripción:</strong> {{ $semillero->descripcion }}</p>
                <p><strong>Director:</strong> {{ $semillero->director->name }} ({{ $semillero->director->email }})</p>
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
                                <th>Fase Actual</th>
                                <th>Fecha Inicio</th>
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
                <h5>Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Total de Integrantes:</strong>
                    <span class="badge bg-info float-end">{{ $semillero->integrantes->count() }}</span>
                </div>
                <div class="mb-3">
                    <strong>Integrantes Activos:</strong>
                    <span class="badge bg-success float-end">{{ $semillero->integrantes->where('activo', true)->count() }}</span>
                </div>
                <div class="mb-3">
                    <strong>Integrantes Inactivos:</strong>
                    <span class="badge bg-secondary float-end">{{ $semillero->integrantes->where('activo', false)->count() }}</span>
                </div>
                <div class="mb-3">
                    <strong>Total de Proyectos:</strong>
                    <span class="badge bg-primary float-end">{{ $semillero->proyectos->count() }}</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Integrantes</h5>
            </div>
            <div class="card-body">
                @if($semillero->integrantes->count() > 0)
                <div class="list-group">
                    @foreach($semillero->integrantes->take(5) as $integrante)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $integrante->usuario->name }}</h6>
                                <small class="text-muted">{{ $integrante->usuario->email }}</small>
                            </div>
                            <span class="badge bg-{{ $integrante->activo ? 'success' : 'secondary' }}">
                                {{ $integrante->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($semillero->integrantes->count() > 5)
                <div class="text-center mt-2">
                    <small class="text-muted">+{{ $semillero->integrantes->count() - 5 }} integrantes más</small>
                </div>
                @endif
                @else
                <div class="alert alert-info">
                    No hay integrantes en este semillero.
                </div>
                @endif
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
                    <div class="mb-3">
                        <label for="director_id" class="form-label">Director</label>
                        <select class="form-select" id="director_id" name="director_id" required>
                            <option value="">Seleccione un director</option>
                            @foreach($directores as $director)
                            <option value="{{ $director->id }}" {{ $semillero->director_id == $director->id ? 'selected' : '' }}>
                                {{ $director->name }} - {{ $director->email }}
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

<!-- Modal Eliminar Semillero -->
<div class="modal fade" id="deleteSemilleroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar el semillero <strong>{{ $semillero->nombre }}</strong>?</p>
                <p class="text-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Esta acción eliminará:
                </p>
                <ul class="text-danger">
                    <li>{{ $semillero->proyectos->count() }} proyectos</li>
                    <li>{{ $semillero->integrantes->count() }} integrantes</li>
                    <li>Todas las fases de los proyectos</li>
                </ul>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('semilleros.destroy', $semillero) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection