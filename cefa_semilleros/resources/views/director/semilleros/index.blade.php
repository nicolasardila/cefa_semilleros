@extends('layouts.app')

@section('title', 'Mis Semilleros')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Mis Semilleros</h1>
    <button class="btn btn-primary" onclick="openModal('createSemilleroModal')">
        <i class="fas fa-plus me-1"></i> Nuevo Semillero
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row">
    @forelse($semilleros as $semillero)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $semillero->nombre }}</h5>
                <p class="card-text text-muted">{{ Str::limit($semillero->descripcion, 100) }}</p>
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-info">{{ $semillero->integrantes_count }} integrantes</span>
                    <span class="badge bg-success">{{ $semillero->proyectos_count }} proyectos</span>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <div class="btn-group w-100">
                    <a href="{{ route('semilleros.show', $semillero) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i>
                    </a>
                    <button class="btn btn-sm btn-outline-warning" onclick="openModal('editSemilleroModal{{ $semillero->id }}')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteSemilleroModal{{ $semillero->id }}')">
                        <i class="fas fa-trash"></i>
                    </button>
                    <a href="{{ route('semilleros.integrantes.index', $semillero) }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-users"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Semillero -->
    <div class="modal fade" id="editSemilleroModal{{ $semillero->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Semillero</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('semilleros.update', $semillero) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre{{ $semillero->id }}" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre{{ $semillero->id }}" name="nombre" 
                                   value="{{ $semillero->nombre }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion{{ $semillero->id }}" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion{{ $semillero->id }}" name="descripcion" 
                                      rows="3" required>{{ $semillero->descripcion }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Eliminar Semillero -->
    <div class="modal fade" id="deleteSemilleroModal{{ $semillero->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas eliminar el semillero <strong>{{ $semillero->nombre }}</strong>?</p>
                    <p class="text-danger">Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form action="{{ route('semilleros.destroy', $semillero) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>No tienes semilleros asignados.
        </div>
    </div>
    @endforelse
</div>

<!-- Modal Crear Semillero -->
<div class="modal fade" id="createSemilleroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Semillero</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('semilleros.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection