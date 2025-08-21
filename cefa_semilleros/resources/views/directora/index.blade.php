<div class="row">
    <div class="col-md-4">
        <div class="card card-dashboard mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Semilleros</h5>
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
                        <h5 class="card-title">Proyectos</h5>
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
                <a href="{{ route('eventos.index') }}" class="btn btn-sm btn-info mt-2">Gestionar</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Reportes de Avance</h5>
            </div>
            <div class="card-body">
                <p>Accede a los reportes detallados del avance de todos los proyectos del sistema.</p>
                <a href="{{ route('reportes') }}" class="btn btn-primary">
                    <i class="fas fa-chart-bar me-2"></i> Ver Reportes
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('semilleros.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i> Crear Semillero
                    </a>
                    <a href="{{ route('eventos.create') }}" class="btn btn-outline-info">
                        <i class="fas fa-calendar-plus me-2"></i> Crear Evento
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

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
                        | Creado por: {{ $evento->usuario->name }}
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