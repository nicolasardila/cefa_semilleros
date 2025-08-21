@props(['evento'])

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
            @isset($evento->usuario)
            <br>
            <small class="text-muted">
                <i class="fas fa-user me-1"></i>
                {{ $evento->usuario->name }}
            </small>
            @endisset
        </div>
        @if($attributes->has('actions'))
        <div class="btn-group">
            <a href="{{ route('eventos.show', $evento) }}" class="btn btn-sm btn-outline-info">
                <i class="fas fa-eye"></i>
            </a>
            @can('update', $evento)
            <button class="btn btn-sm btn-outline-warning" onclick="openModal('editEventoModal{{ $evento->id }}')">
                <i class="fas fa-edit"></i>
            </button>
            @endcan
            @can('delete', $evento)
            <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteEventoModal{{ $evento->id }}')">
                <i class="fas fa-trash"></i>
            </button>
            @endcan
        </div>
        @endif
    </div>
</div>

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