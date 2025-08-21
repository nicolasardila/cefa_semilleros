@props(['semillero'])

<div class="card">
    <div class="card-header">
        <h5>Estadísticas del Semillero</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-4">
                <div class="mb-2">
                    <i class="fas fa-users fa-2x text-primary"></i>
                </div>
                <h4>{{ $semillero->integrantes->count() }}</h4>
                <small class="text-muted">Integrantes</small>
            </div>
            <div class="col-4">
                <div class="mb-2">
                    <i class="fas fa-user-check fa-2x text-success"></i>
                </div>
                <h4>{{ $semillero->integrantes->where('activo', true)->count() }}</h4>
                <small class="text-muted">Activos</small>
            </div>
            <div class="col-4">
                <div class="mb-2">
                    <i class="fas fa-project-diagram fa-2x text-info"></i>
                </div>
                <h4>{{ $semillero->proyectos->count() }}</h4>
                <small class="text-muted">Proyectos</small>
            </div>
        </div>
    </div>
</div>