@props(['proyecto'])

<div class="timeline">
    @foreach($proyecto->fases->sortBy('fecha_inicio') as $fase)
    <div class="timeline-item {{ $fase->fase == $proyecto->faseActual()->fase ? 'active' : '' }}">
        <div class="timeline-marker">
            <i class="fas fa-{{
                ['propuesta' => 'lightbulb',
                 'analisis' => 'search',
                 'diseno' => 'pencil-ruler',
                 'desarrollo' => 'code',
                 'prueba' => 'check-circle',
                 'implantacion' => 'rocket'
                ][$fase->fase] ?? 'circle'
            }}"></i>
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