@extends('layouts.app')

@section('title', $evento->titulo)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $evento->titulo }}</h1>
    @can('update', $evento)
    <div class="btn-group">
        <button class="btn btn-warning" onclick="openModal('editEventoModal')">
            <i class="fas fa-edit me-1"></i> Editar
        </button>
        <button class="btn btn-danger" onclick="openModal('deleteEventoModal')">
            <i class="fas fa-trash me-1"></i> Eliminar
        </button>
    </div>
    @endcan
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Detalles del Evento</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6>Descripción</h6>
                    <p class="text-muted">{{ $evento->descripcion }}</p>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Fecha de Inicio</h6>
                        <p class="text-muted">
                            <i class="fas fa-calendar-day me-2"></i>
                            {{ $evento->fecha_inicio->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Fecha de Fin</h6>
                        <p class="text-muted">
                            <i class="fas fa-calendar-check me-2"></i>
                            {{ $evento->fecha_fin->format('d/m/Y') }}
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <h6>Duración</h6>
                    <p class="text-muted">
                        <i class="fas fa-clock me-2"></i>
                        {{ $evento->fecha_inicio->diffInDays($evento->fecha_fin) + 1 }} días
                    </p>
                </div>

                <div class="mb-4">
                    <h6>Estado</h6>
                    <p>
                        @php
                            $now = now();
                            $estado = '';
                            if ($now->gt($evento->fecha_fin)) {
                                $estado = 'finalizado';
                                $color = 'secondary';
                            } elseif ($now->between($evento->fecha_inicio, $evento->fecha_fin)) {
                                $estado = 'en curso';
                                $color = 'success';
                            } else {
                                $estado = 'próximo';
                                $color = 'primary';
                            }
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ ucfirst($estado) }}</span>
                    </p>
                </div>

                <div>
                    <h6>Creado por</h6>
                    <p class="text-muted">
                        <i class="fas fa-user me-2"></i>
                        {{ $evento->usuario->name }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Información Adicional</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Fecha de creación:</strong>
                    <p class="text-muted">{{ $evento->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="mb-3">
                    <strong>Última actualización:</strong>
                    <p class="text-muted">{{ $evento->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Acciones</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('eventos.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Volver al listado
                    </a>
                    @can('update', $evento)
                    <button class="btn btn-outline-warning" onclick="openModal('editEventoModal')">
                        <i class="fas fa-edit me-2"></i> Editar Evento
                    </button>
                    <button class="btn btn-outline-danger" onclick="openModal('deleteEventoModal')">
                        <i class="fas fa-trash me-2"></i> Eliminar Evento
                    </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

@can('update', $evento)
<!-- Modal Editar Evento -->
<div class="modal fade" id="editEventoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('eventos.update', $evento) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               value="{{ $evento->titulo }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" 
                                  rows="3" required>{{ $evento->descripcion }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                                <input type="date" class="form-control" id="fecha_inicio" 
                                       name="fecha_inicio" value="{{ $evento->fecha_inicio->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_fin" class="form-label">Fecha Fin</label>
                                <input type="date" class="form-control" id="fecha_fin" 
                                       name="fecha_fin" value="{{ $evento->fecha_fin->format('Y-m-d') }}" required>
                            </div>
                        </div>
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

<!-- Modal Eliminar Evento -->
<div class="modal fade" id="deleteEventoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar el evento <strong>{{ $evento->titulo }}</strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('eventos.destroy', $evento) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection