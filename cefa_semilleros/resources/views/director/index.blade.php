<div class="row">
    <div class="col-md-4">
        <div class="card card-dashboard mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Mis Semilleros</h5>
                        <h2 class="card-text">{{ $semilleros }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-seedling fa-3x text-primary"></i>
                    </div>
                </div>
                <a href="{{ route('semilleros.index') }}" class="btn btn-sm btn-primary mt-2">Gestionar</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-dashboard mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Mis Proyectos</h5>
                        <h2 class="card-text">{{ $proyectos }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-project-diagram fa-3x text-success"></i>
                    </div>
                </div>
                <a href="{{ route('proyectos.index') }}" class="btn btn-sm btn-success mt-2">Gestionar</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-dashboard mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Próximos Eventos</h5>
                        <h2 class="card-text">{{ $eventos->count() }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-3x text-info"></i>
                    </div>
                </div>
                <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-info mt-2">Ver Calendario</a>
            </div>
        </div>
    </div>
</div>

@if(isset($misProyectos) && $misProyectos->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Mis Proyectos Recientes</h5>
                
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Semillero</th>
                                <th>Fase Actual</th>
                                <th>Inicio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($misProyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->nombre }}</td>
                                <td>{{ $proyecto->semillero->nombre }}</td>
                                <td>
                                    @if($proyecto->faseActual())
                                    <span class="badge phase-badge bg-{{ $proyecto->faseActual()->fase == 'implantacion' ? 'success' : 'primary' }}">
                                        {{ ucfirst($proyecto->faseActual()->fase) }}
                                    </span>
                                    @else
                                    <span class="badge bg-secondary">Sin fase</span>
                                    @endif
                                </td>
                                <td>{{ $proyecto->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">Ver</a>
                                    <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">Editar</a>
                                    <button class="btn btn-sm btn-primary" onclick="openModal('avanzarFaseModal{{ $proyecto->id }}')">
                                        Avanzar Fase
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal para avanzar fase -->
                            <div class="modal fade" id="avanzarFaseModal{{ $proyecto->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Avanzar Fase del Proyecto</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('proyectos.avanzar-fase', $proyecto) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p>Proyecto: <strong>{{ $proyecto->nombre }}</strong></p>
                                                <p>Fase actual: <strong>{{ $proyecto->faseActual() ? ucfirst($proyecto->faseActual()->fase) : 'Sin fase' }}</strong></p>
                                                
                                                <div class="mb-3">
                                                    <label for="observaciones_actual" class="form-label">Observaciones fase actual:</label>
                                                    <textarea class="form-control" id="observaciones_actual" name="observaciones_actual" rows="3"></textarea>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="observaciones_nueva" class="form-label">Observaciones nueva fase:</label>
                                                    <textarea class="form-control" id="observaciones_nueva" name="observaciones_nueva" rows="3"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-primary">Avanzar Fase</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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
            <div class="card-header d-flex justify-content-between align-items-center">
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