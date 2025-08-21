@props(['fase'])

@php
    $colores = [
        'propuesta' => 'secondary',
        'analisis' => 'info',
        'diseno' => 'primary',
        'desarrollo' => 'warning',
        'prueba' => 'success',
        'implantacion' => 'dark'
    ];
    
    $iconos = [
        'propuesta' => 'lightbulb',
        'analisis' => 'search',
        'diseno' => 'pencil-ruler',
        'desarrollo' => 'code',
        'prueba' => 'check-circle',
        'implantacion' => 'rocket'
    ];
    
    $color = $colores[$fase] ?? 'secondary';
    $icono = $iconos[$fase] ?? 'circle';
@endphp

<span class="badge bg-{{ $color }} phase-badge">
    <i class="fas fa-{{ $icono }} me-1"></i>
    {{ ucfirst($fase) }}
</span>

<style>
.phase-badge {
    font-size: 0.85rem;
    padding: 0.5em 0.8em;
}
</style>