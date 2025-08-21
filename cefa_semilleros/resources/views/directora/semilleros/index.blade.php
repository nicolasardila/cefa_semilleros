@extends('layouts.app')

@section('title', 'Todos los Semilleros')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Todos los Semilleros</h1>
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Director</th>
                        <th>Integrantes</th>
                        <th>Proyectos</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semilleros as $semillero)
                    <tr>
                        <td>{{ $semillero->nombre }}</td>
                        <td>{{ $semillero->director->name }}</td>
                        <td>
                            <span class="badge bg-info">{{ $semillero->integrantes_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-success">{{ $semillero->proyectos_count }}</span>
                        </td>
                        <td>{{ $semillero->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('semilleros.show', $semillero) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-warning" onclick="openModal('editSemilleroModal{{ $semillero->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteSemilleroModal{{ $semillero->id }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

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
                                        <div class="mb-3">
                                            <label for="director_id{{ $semillero->id }}" class="form-label">Director</label>
                                            <select class="form-select" id="director_id{{ $semillero->id }}" name="director_id" required>
                                                <option value="">Seleccione un director</option>
                                                @foreach($directores as $director)
                                                <option value="{{ $director->id }}" {{ $semillero->director_id == $director->id ? 'selected' : '' }}>
                                                    {{ $director->name }} - {{ $director->email }}
                                                </option>
                                                @endforeach
                                            </select>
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
                                    <p class="text-danger">Esta acción eliminará todos los proyectos e integrantes asociados.</p>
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
                    <tr>
                        <td colspan="6" class="text-center">
                            <div class="alert alert-info my-3">
                                <i class="fas fa-info-circle me-2"></i>No hay semilleros registrados.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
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
                    <div class="mb-3">
                        <label for="director_id" class="form-label">Director</label>
                        <select class="form-select" id="director_id" name="director_id" required>
                            <option value="">Seleccione un director</option>
                            @foreach($directores as $director)
                            <option value="{{ $director->id }}">{{ $director->name }} - {{ $director->email }}</option>
                            @endforeach
                        </select>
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