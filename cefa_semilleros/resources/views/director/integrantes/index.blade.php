@extends('layouts.app')

@section('title', 'Integrantes de ' . $semillero->nombre)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Integrantes de {{ $semillero->nombre }}</h1>
    <button class="btn btn-primary" onclick="openModal('addIntegranteModal')">
        <i class="fas fa-user-plus me-1"></i> Agregar Integrante
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" id="integrantesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="activos-tab" data-bs-toggle="tab" data-bs-target="#activos" type="button" role="tab">
                    Activos ({{ $integrantes->where('activo', true)->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="inactivos-tab" data-bs-toggle="tab" data-bs-target="#inactivos" type="button" role="tab">
                    Inactivos ({{ $integrantes->where('activo', false)->count() }})
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="integrantesTabContent">
            <!-- Pestaña de integrantes activos -->
            <div class="tab-pane fade show active" id="activos" role="tabpanel">
                @if($integrantes->where('activo', true)->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Fecha Ingreso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($integrantes->where('activo', true) as $integrante)
                            <tr>
                                <td>{{ $integrante->usuario->name }}</td>
                                <td>{{ $integrante->usuario->email }}</td>
                                <td>{{ $integrante->fecha_ingreso->format('d/m/Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="openModal('editIntegranteModal{{ $integrante->id }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="openModal('removeIntegranteModal{{ $integrante->id }}')">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Editar Integrante -->
                            <div class="modal fade" id="editIntegranteModal{{ $integrante->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar Integrante</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('semilleros.integrantes.update', [$semillero, $integrante]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Usuario:</label>
                                                    <p class="form-control-static">{{ $integrante->usuario->name }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="fecha_ingreso{{ $integrante->id }}" class="form-label">Fecha de Ingreso</label>
                                                    <input type="date" class="form-control" id="fecha_ingreso{{ $integrante->id }}" 
                                                           name="fecha_ingreso" value="{{ $integrante->fecha_ingreso->format('Y-m-d') }}" required>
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

                            <!-- Modal Retirar Integrante -->
                            <div class="modal fade" id="removeIntegranteModal{{ $integrante->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Retirar Integrante</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('semilleros.integrantes.update', [$semillero, $integrante]) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p>¿Estás seguro de que deseas retirar a <strong>{{ $integrante->usuario->name }}</strong> del semillero?</p>
                                                <input type="hidden" name="activo" value="0">
                                                <div class="mb-3">
                                                    <label for="fecha_retiro{{ $integrante->id }}" class="form-label">Fecha de Retiro</label>
                                                    <input type="date" class="form-control" id="fecha_retiro{{ $integrante->id }}" 
                                                           name="fecha_retiro" value="{{ now()->format('Y-m-d') }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-danger">Retirar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info">
                    No hay integrantes activos en este semillero.
                </div>
                @endif
            </div>

            <!-- Pestaña de integrantes inactivos -->
            <div class="tab-pane fade" id="inactivos" role="tabpanel">
                @if($integrantes->where('activo', false)->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Fecha Ingreso</th>
                                <th>Fecha Retiro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($integrantes->where('activo', false) as $integrante)
                            <tr>
                                <td>{{ $integrante->usuario->name }}</td>
                                <td>{{ $integrante->usuario->email }}</td>
                                <td>{{ $integrante->fecha_ingreso->format('d/m/Y') }}</td>
                                <td>{{ $integrante->fecha_retiro->format('d/m/Y') }}</td>
                                <td>
                                    <form action="{{ route('semilleros.integrantes.update', [$semillero, $integrante]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="activo" value="1">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-user-plus"></i> Reactivar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info">
                    No hay integrantes inactivos en este semillero.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Integrante -->
<div class="modal fade" id="addIntegranteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Integrante al Semillero</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('semilleros.integrantes.store', $semillero) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Seleccionar Aprendiz</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">Seleccione un aprendiz</option>
                            @foreach($aprendices as $aprendiz)
                            <option value="{{ $aprendiz->id }}">{{ $aprendiz->name }} - {{ $aprendiz->email }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
                        <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" 
                               value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection