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
        <button class="btn btn-primary" onclick="openModal('createEventoModal')">
            <i class="fas fa-plus me-1"></i> Nuevo Evento
        </button>
        @endcan
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<!-- Los mismos modales de la versión anterior -->

@section('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />
<style>
#calendar {
    max-width: 100%;
    margin: 0 auto;
}
.fc-event {
    cursor: pointer;
}
</style>
@endsection

@section('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/locales/es.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: @json($eventos->map(function($evento) {
            return {
                id: $evento->id,
                title: $evento->titulo,
                start: $evento->fecha_inicio->format('Y-m-d H:i:s'),
                end: $evento->fecha_fin->format('Y-m-d H:i:s'),
                description: $evento->descripcion,
                color: '#0d6efd'
            };
        })),
        eventClick: function(info) {
            showEventDetails(info.event);
        },
        dateClick: function(info) {
            // Puedes usar esto para crear eventos al hacer clic en una fecha
            console.log('Clicked on: ' + info.dateStr);
        }
    });
    calendar.render();
});

function showEventDetails(event) {
    const start = new Date(event.start);
    const end = new Date(event.end);
    
    // Usar el mismo modal de la versión anterior
    document.getElementById('eventoModalTitle').textContent = event.title;
    document.getElementById('eventoModalContent').innerHTML = `
        <p><strong>Descripción:</strong> ${event.extendedProps.description || 'Sin descripción'}</p>
        <p><strong>Fecha:</strong> ${start.toLocaleDateString('es-ES')}</p>
        <p><strong>Hora:</strong> ${start.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })} - 
        ${end.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</p>
    `;
    
    window.currentEvent = { id: event.id };
    
    const modal = new bootstrap.Modal(document.getElementById('eventoModal'));
    modal.show();
}
</script>
@endsection
@endsection