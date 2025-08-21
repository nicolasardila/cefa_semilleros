<div class="row">
    <div class="col-md-6">
        <div class="card card-dashboard mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Mi Semillero</h5>
                        @if($semillero)
                            <h4 class="card-text">{{ $semillero->nombre }}</h4>
                            <p class="text-muted">{{ $semillero->descripcion }}</p>
                        @else
                            <p class="text-warning">No estás asignado a ningún semillero</p>
                        @endif
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-seedling fa-3x text-primary"></i>
                    </div>
                </div>
                @if($semillero)
                <a href="{{ route('semilleros.show', $semillero) }}" class="btn btn-sm btn-primary mt-2">Ver Detalles</a>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card card-dashboard mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Proyectos del Semillero</h5>
                        <h2 class="card-text">{{ $proyectos->count() }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-project-diagram fa-3x text-success"></i>
                    </div>
                </div>
                <a href="{{ route('proyectos.index') }}" class="btn btn-sm btn-success mt-2">Ver Proyectos</a>
            </div>
        </div>
    </div>
</div>

@if($proyectos->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Proyectos de mi Semillero</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Fase Actual</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->nombre }}</td>
                                <td>{{ Str::limit($proyecto->descripcion, 50) }}</td>
                                <td>
                                    @if($proyecto->faseActual())
                                    <span class="badge phase-badge bg-{{ $proyecto->faseActual()->fase == 'implantacion' ? 'success' : 'primary' }}">
                                        {{ ucfirst($proyecto->faseActual()->fase) }}
                                    </span>
                                    @else
                                    <span class="badge bg-secondary">Sin fase</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">Ver Detalles</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if(isset($eventos) && $eventos->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Próximos Eventos</h5>
            </div>
            <div class="card-body">
                @foreach($eventos as $evento)
                <div class="calendar-event">
                    <h6>{{ $evento->titulo }}</h6>
                    <p class="mb-1">{{ $evento->descripcion }}</p>
                    <small class="text-muted">
                        <i class="fas fa-calendar-day"></i> 
                        {{ $evento->fecha_inicio->format('d/m/Y') }} 
                        @if($evento->fecha_fin != $evento->fecha_inicio)
                        al {{ $evento->fecha_fin->format('d/m/Y') }}
                        @endif
                    </small>
                </div>
                @endforeach
                <div class="text-center mt-3">
                    <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-outline-primary">Ver todos los eventos</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif