@extends('layouts.app')

@section('title', 'Eventos Institucionales')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Eventos Institucionales</h1>
    <button class="btn btn-primary" onclick="openModal('createEventoModal')">
        <i class="fas fa-plus me-1"></i> Nuevo Evento
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    <!-- Lista de Próximos Eventos -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Próximos Eventos</h5>
            </div>
            <div class="card-body">
                @if($eventos->where('fecha_inicio', '>=', now())->count() > 0)
                    @foreach($eventos->where('fecha_inicio', '>=', now())->sortBy('fecha_inicio') as $evento)
                    <div class="calendar-event mb-3 p-3 rounded">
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

                    <!-- Modal Editar Evento -->
                    <div class="modal fade" id="editEventoModal{{ $evento->id }}" tabindex="-1" aria-hidden="true">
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
                                            <label for="titulo{{ $evento->id }}" class="form-label">Título</label>
                                            <input type="text" class="form-control" id="titulo{{ $evento->id }}" name="titulo" 
                                                   value="{{ $evento->titulo }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="descripcion{{ $evento->id }}" class="form-label">Descripción</label>
                                            <textarea class="form-control" id="descripcion{{ $evento->id }}" name="descripcion" 
                                                      rows="3" required>{{ $evento->descripcion }}</textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="fecha_inicio{{ $evento->id }}" class="form-label">Fecha Inicio</label>
                                                    <input type="date" class="form-control" id="fecha_inicio{{ $evento->id }}" 
                                                           name="fecha_inicio" value="{{ $evento->fecha_inicio->format('Y-m-d') }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="fecha_fin{{ $evento->id }}" class="form-label">Fecha Fin</label>
                                                    <input type="date" class="form-control" id="fecha_fin{{ $evento->id }}" 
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
                    <div class="modal fade" id="deleteEventoModal{{ $evento->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Confirmar Eliminación</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>¿Estás seguro de que deseas eliminar el evento <strong>{{ $evento->titulo }}</strong>?</p>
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
                    @endforeach
                @else
                    <div class="alert alert-info">
                        No hay eventos próximos programados.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Estadísticas y Eventos Pasados -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3"><strong>Total de Eventos:</strong> <span class="badge bg-primary float-end">{{ $eventos->count() }}</span></div>
                <div class="mb-3"><strong>Eventos Futuros:</strong> <span class="badge bg-success float-end">{{ $eventos->where('fecha_inicio', '>=', now())->count() }}</span></div>
                <div class="mb-3"><strong>Eventos Pasados:</strong> <span class="badge bg-secondary float-end">{{ $eventos->where('fecha_fin', '<', now())->count() }}</span></div>
                <div class="mb-3"><strong>Eventos en Curso:</strong> <span class="badge bg-info float-end">{{ $eventos->where('fecha_inicio', '<=', now())->where('fecha_fin', '>=', now())->count() }}</span></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h5>Eventos Pasados Recientes</h5></div>
            <div class="card-body">
                @if($eventos->where('fecha_fin', '<', now())->count() > 0)
                    <div class="list-group">
                        @foreach($eventos->where('fecha_fin', '<', now())->sortByDesc('fecha_fin')->take(5) as $evento)
                        <div class="list-group-item">
                            <h6 class="mb-1">{{ $evento->titulo }}</h6>
                            <small class="text-muted">{{ $evento->fecha_inicio->format('d/m/Y') }} - {{ $evento->fecha_fin->format('d/m/Y') }}</small>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">No hay eventos pasados registrados.</div>
                @endif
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

<!-- Calendario -->
<div class="card mb-4">
    <div class="card-header"><h5>Calendario de Eventos</h5></div>
    <div class="card-body">
        <div id="calendar"></div>
    </div>
    </div>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Eventos</h1>
    <div class="btn-group">
        <a href="{{ route('eventos.calendar') }}" class="btn btn-primary">
            <i class="fas fa-calendar me-1"></i> Vista Calendario
        </a>
        @can('create', App\Models\Evento::class)
        <button class="btn btn-primary" onclick="openModal('createEventoModal')">
            <i class="fas fa-plus me-1"></i> Nuevo Evento
        </button>
        @endcan
    </div>
</div>
</div>

<!-- Modal Información Evento -->
<div class="modal fade" id="eventoInfoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Información del Evento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="eventoInfoBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
        navLinks: true,
        editable: false,
        events: [
            @foreach($eventos as $evento)
            {
                title: "{{ $evento->titulo }}",
                start: "{{ $evento->fecha_inicio->format('Y-m-d') }}",
                end: "{{ $evento->fecha_fin->copy()->addDay()->format('Y-m-d') }}",
                description: "{{ $evento->descripcion }}",
                extendedProps: { creador: "{{ $evento->usuario->name }}" }
            },
            @endforeach
        ],
        eventDidMount: function(info) {
            new bootstrap.Tooltip(info.el, {
                title: info.event.extendedProps.description + " (Creado por: " + info.event.extendedProps.creador + ")",
                placement: 'top', trigger: 'hover', container: 'body'
            });
        },
        eventClick: function(info) {
            var evento = info.event;
            var contenido = `
                <p><strong>${evento.title}</strong></p>
                <p>${evento.extendedProps.description}</p>
                <p>Creado por: ${evento.extendedProps.creador}</p>
                <p>Desde: ${evento.start.toLocaleDateString()} Hasta: ${evento.end ? new Date(evento.end - 86400000).toLocaleDateString() : ''}</p>
            `;
            var modal = new bootstrap.Modal(document.getElementById('eventoInfoModal'));
            document.getElementById('eventoInfoBody').innerHTML = contenido;
            modal.show();
        }
    });

    calendar.render();
});
</script>

<style>
.calendar-event {
    background-color: #f8f9fa;
    border-left: 4px solid #0d6efd;
    transition: transform 0.2s;
}
.calendar-event:hover {
    transform: translateX(5px);
}
</style>

@endsection
