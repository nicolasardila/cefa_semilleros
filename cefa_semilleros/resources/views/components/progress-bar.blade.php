@props(['proyecto'])

@php
    $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];
    $faseIndex = $proyecto->faseActual() ? array_search($proyecto->faseActual()->fase, $fases) : -1;
    $progress = $faseIndex >= 0 ? (($faseIndex + 1) / count($fases)) * 100 : 0;
@endphp

<div class="progress" style="height: 8px;">
    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%"></div>
</div>
<small class="text-muted">{{ round($progress) }}% completado</small>