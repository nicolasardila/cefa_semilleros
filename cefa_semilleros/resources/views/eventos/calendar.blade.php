@extends('layouts.app')

@section('title', 'Calendario de Eventos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Calendario de Eventos</h1>
    <div class="btn-group">
        <a href="{{ route('eventos.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-list me-1"></i> Vista Lista
        </a>
        @can('create', App\Models\Evento::class)
        <a href="{{ route('eventos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Nuevo Evento
        </a>
        @endcan
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<!-- Modal detalles de evento -->
<div class="modal fade" id="eventoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-primary">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="eventoModalTitle">Detalles del Evento</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card shadow-sm">
                    <div class="card-body" id="eventoModalContent"></div>
                </div>
            </div>
            <div class="modal-footer" id="eventoModalFooter">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal editar evento -->
<div class="modal fade" id="editEventoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-warning">
            <form id="editEventoForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Editar Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editTitulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="editTitulo" name="titulo" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDescripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="editDescripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editFechaInicio" class="form-label">Fecha Inicio</label>
                        <input type="datetime-local" class="form-control" id="editFechaInicio" name="fecha_inicio" required>
                    </div>
                    <div class="mb-3">
                        <label for="editFechaFin" class="form-label">Fecha Fin</label>
                        <input type="datetime-local" class="form-control" id="editFechaFin" name="fecha_fin" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
<style>
/* Calendario */
#calendar {
    max-width: 100%;
    margin: 0 auto;
    height: 650px;
}
.fc-event {
    cursor: pointer;
    border-radius: 6px !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    padding: 4px 6px;
}
.fc-day-today {
    background-color: #e3f2fd !important;
}

/* Botones institucionales */
.btn-primary {
    background-color: #0b3d91;
    border-color: #0b3d91;
}
.btn-primary:hover {
    background-color: #092c6d;
    border-color: #092c6d;
}

.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
}
.btn-secondary:hover {
    background-color: #5a6268;
    border-color: #545b62;
}

.btn-success {
    background-color: #198754;
    border-color: #198754;
}
.btn-success:hover {
    background-color: #146c43;
    border-color: #14532d;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
}
.btn-warning:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}

/* Modales institucionales */
.modal-header.bg-primary {
    background-color: #0b3d91 !important;
    color: #fff !important;
}

.modal-header.bg-warning {
    background-color: #ffc107 !important;
    color: #212529 !important;
}

.card.shadow-sm {
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
</style>
@endsection


@section('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/locales/es.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var eventosData = [
        @foreach($eventos as $evento)
        {
            id: '{{ $evento->id }}',
            title: '{{ addslashes($evento->titulo) }}',
            start: '{{ $evento->fecha_inicio->format('Y-m-d\TH:i:s') }}',
            end: '{{ $evento->fecha_fin->format('Y-m-d\TH:i:s') }}',
            description: '{{ addslashes($evento->descripcion) }}',
            usuario: '{{ addslashes($evento->usuario->name) }}',
            canUpdate: {{ auth()->user()->can('update', $evento) ? 'true' : 'false' }},
            canDelete: {{ auth()->user()->can('delete', $evento) ? 'true' : 'false' }},
            color: '{{ $evento->fecha_fin < now() ? "#6c757d" : ($evento->fecha_inicio <= now() && $evento->fecha_fin >= now() ? "#0d6efd" : "#198754") }}'
        },
        @endforeach
    ];

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: eventosData,
        eventClick: function(info) {
            showEventDetails(info.event);
        },
        eventDidMount: function(info) {
            new bootstrap.Tooltip(info.el, {
                title: `Creado por: ${info.event.extendedProps.usuario}`,
                placement: 'top',
                trigger: 'hover'
            });
        }
    });

    calendar.render();
});

function showEventDetails(event) {
    const start = new Date(event.start);
    const end = new Date(event.end);

    document.getElementById('eventoModalTitle').textContent = event.title;
    document.getElementById('eventoModalContent').innerHTML = `
        <p><strong>Descripción:</strong> ${event.extendedProps.description || 'Sin descripción'}</p>
        <p><strong>Fecha:</strong> ${start.toLocaleDateString('es-ES')} - ${end.toLocaleDateString('es-ES')}</p>
        <p><strong>Hora:</strong> ${start.toLocaleTimeString('es-ES')} - ${end.toLocaleTimeString('es-ES')}</p>
        <p><strong>Creado por:</strong> ${event.extendedProps.usuario}</p>
    `;

    window.currentEvent = {
        id: event.id,
        title: event.title,
        description: event.extendedProps.description,
        fecha_inicio: event.start.toISOString(),
        fecha_fin: event.end.toISOString()
    };

    const footer = document.getElementById('eventoModalFooter');
    footer.querySelectorAll('.btn-action').forEach(btn => btn.remove());

    if (event.extendedProps.canUpdate) {
        const editBtn = document.createElement('button');
        editBtn.className = 'btn btn-warning btn-action';
        editBtn.innerHTML = '<i class="fas fa-edit me-1"></i> Editar';
        editBtn.onclick = () => openEditModal();
        footer.prepend(editBtn);
    }

    if (event.extendedProps.canDelete) {
        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'btn btn-danger btn-action';
        deleteBtn.innerHTML = '<i class="fas fa-trash me-1"></i> Eliminar';
        deleteBtn.onclick = deleteEvento;
        footer.prepend(deleteBtn);
    }

    new bootstrap.Modal(document.getElementById('eventoModal')).show();
}

function openEditModal() {
    const event = window.currentEvent;
    if (!event) return;

    document.getElementById('editTitulo').value = event.title;
    document.getElementById('editDescripcion').value = event.description;
    document.getElementById('editFechaInicio').value = event.fecha_inicio.substring(0,16);
    document.getElementById('editFechaFin').value = event.fecha_fin.substring(0,16);

    document.getElementById('editEventoForm').action = '/eventos/' + event.id;
    new bootstrap.Modal(document.getElementById('editEventoModal')).show();
}

function deleteEvento() {
    if (window.currentEvent && confirm('¿Estás seguro de eliminar este evento?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/eventos/' + window.currentEvent.id;

        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
