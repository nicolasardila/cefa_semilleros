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
            <br>
            <small class="text-muted">
                <i class="fas fa-user me-1"></i>
                Creado por: {{ $evento->usuario->name }}
            </small>
        </div>
        <div class="btn-group">
            <button class="btn btn-sm btn-outline-warning" onclick="openModal('editEventoModal{{ $evento->id }}')">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger" onclick="openModal('deleteEventoModal{{ $evento->id }}')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>

<!-- Modal Editar Evento -->
<div class="modal fade" id="editEventoModal{{ $evento->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('eventos.update', $evento) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="titulo{{ $evento->id }}" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo{{ $evento->id }}" name="titulo" value="{{ $evento->titulo }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion{{ $evento->id }}" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion{{ $evento->id }}" name="descripcion" rows="3" required>{{ $evento->descripcion }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_inicio{{ $evento->id }}" class="form-label">Fecha Inicio</label>
                                <input type="date" class="form-control" id="fecha_inicio{{ $evento->id }}" name="fecha_inicio" value="{{ $evento->fecha_inicio->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fecha_fin{{ $evento->id }}" class="form-label">Fecha Fin</label>
                                <input type="date" class="form-control" id="fecha_fin{{ $evento->id }}" name="fecha_fin" value="{{ $evento->fecha_fin->format('Y-m-d') }}" required>
                            </div>
                        </div>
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

<!-- Modal Eliminar Evento -->
<div class="modal fade" id="deleteEventoModal{{ $evento->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar el evento <strong>{{ $evento->titulo }}</strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('eventos.destroy', $evento) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
