@extends('layouts.app')

@section('title', 'Eventos Institucionales')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Eventos Institucionales</h1>
    <div class="btn-group">
        <button class="btn btn-primary" onclick="openModal('createEventoModal')">
            <i class="fas fa-plus me-1"></i> Nuevo Evento
        </button>
        <a href="{{ route('eventos.calendar') }}" class="btn btn-primary">
            <i class="fas fa-calendar me-1"></i> Vista Calendario
        </a>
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
                <h5>Eventos Futuros</h5>
            </div>
            <div class="card-body">
                @php $eventosFuturos = $eventos->where('fecha_inicio', '>', now())->sortBy('fecha_inicio'); @endphp
                @if($eventosFuturos->count() > 0)
                    @foreach($eventosFuturos as $evento)
                        <div class="calendar-event mb-3 p-3 rounded bg-white">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $evento->titulo }}</h6>
                                    <p class="mb-1 text-muted">{{ $evento->descripcion }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-day me-1"></i>
                                        {{ $evento->fecha_inicio->format('d/m/Y') }}
                                        @if($evento->fecha_fin != $evento->fecha_inicio)
                                            - {{ $evento->fecha_fin->format('d/m/Y') }}
                                        @endif
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>
                                        Creado por: {{ $evento->usuario->name }}
                                    </small>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-warning" onclick="openModal('editEventoModal{{ $evento->id }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteEventoModal{{ $evento->id }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info">No hay eventos futuros.</div>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Eventos en Curso</h5>
            </div>
            <div class="card-body">
                @php $eventosActuales = $eventos->where('fecha_inicio', '<=', now())->where('fecha_fin', '>=', now())->sortBy('fecha_inicio'); @endphp
                @if($eventosActuales->count() > 0)
                    @foreach($eventosActuales as $evento)
                        <div class="calendar-event mb-3 p-3 rounded bg-info text-white">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $evento->titulo }}</h6>
                                    <p class="mb-1">{{ $evento->descripcion }}</p>
                                    <small>
                                        <i class="fas fa-calendar-day me-1"></i>
                                        {{ $evento->fecha_inicio->format('d/m/Y') }}
                                        @if($evento->fecha_fin != $evento->fecha_inicio)
                                            - {{ $evento->fecha_fin->format('d/m/Y') }}
                                        @endif
                                    </small>
                                    <br>
                                    <small>
                                        <i class="fas fa-user me-1"></i>
                                        Creado por: {{ $evento->usuario->name }}
                                    </small>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-light" onclick="openModal('editEventoModal{{ $evento->id }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteEventoModal{{ $evento->id }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info">No hay eventos en curso.</div>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Eventos Pasados</h5>
            </div>
            <div class="card-body">
                @php $eventosPasados = $eventos->where('fecha_fin', '<', now())->sortByDesc('fecha_inicio'); @endphp
                @if($eventosPasados->count() > 0)
                    @foreach($eventosPasados as $evento)
                        <div class="calendar-event mb-3 p-3 rounded bg-light text-muted">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $evento->titulo }}</h6>
                                    <p class="mb-1">{{ $evento->descripcion }}</p>
                                    <small>
                                        <i class="fas fa-calendar-day me-1"></i>
                                        {{ $evento->fecha_inicio->format('d/m/Y') }}
                                        @if($evento->fecha_fin != $evento->fecha_inicio)
                                            - {{ $evento->fecha_fin->format('d/m/Y') }}
                                        @endif
                                    </small>
                                    <br>
                                    <small>
                                        <i class="fas fa-user me-1"></i>
                                        Creado por: {{ $evento->usuario->name }}
                                    </small>
                                </div>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-warning" onclick="openModal('editEventoModal{{ $evento->id }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteEventoModal{{ $evento->id }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info">No hay eventos pasados.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3"><strong>Total de Eventos:</strong> <span class="badge bg-primary float-end">{{ $eventos->count() }}</span></div>
                <div class="mb-3"><strong>Eventos Futuros:</strong> <span class="badge bg-success float-end">{{ $eventosFuturos->count() }}</span></div>
                <div class="mb-3"><strong>Eventos Pasados:</strong> <span class="badge bg-secondary float-end">{{ $eventosPasados->count() }}</span></div>
                <div class="mb-3"><strong>Eventos en Curso:</strong> <span class="badge bg-info float-end">{{ $eventosActuales->count() }}</span></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Evento -->
<div class="modal fade" id="createEventoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('eventos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_fin" class="form-label">Fecha Fin</label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                            </div>
                        </div>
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

<style>
.calendar-event {
    border-left: 4px solid #0d6efd;
    transition: transform 0.2s;
}
.calendar-event:hover {
    transform: translateX(5px);
}
</style>

@endsection
