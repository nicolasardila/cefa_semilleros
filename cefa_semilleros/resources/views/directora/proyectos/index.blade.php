@extends('layouts.app')

@section('title', 'Todos los Proyectos')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Todos los Proyectos</h1>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">Listado de Proyectos</h5>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Buscar proyectos..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button" id="searchButton">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="proyectosTable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Semillero</th>
                        <th>Director</th>
                        <th>Fase Actual</th>
                        <th>Fecha Inicio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyectos as $proyecto)
                    <tr>
                        <td>{{ $proyecto->nombre }}</td>
                        <td>{{ $proyecto->semillero->nombre }}</td>
                        <td>{{ $proyecto->director->name }}</td>
                        <td>
                            @if($proyecto->faseActual())
                            <span class="badge bg-{{
                                ['propuesta' => 'secondary', 'analisis' => 'info', 'diseno' => 'primary',
                                 'desarrollo' => 'warning', 'prueba' => 'success', 'implantacion' => 'dark']
                                [$proyecto->faseActual()->fase] ?? 'secondary'
                            }}">
                                {{ ucfirst($proyecto->faseActual()->fase) }}
                            </span>
                            @else
                            <span class="badge bg-secondary">Sin fase</span>
                            @endif
                        </td>
                        <td>{{ $proyecto->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            <div class="alert alert-info my-3">
                                <i class="fas fa-info-circle me-2"></i>No hay proyectos registrados.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($proyectos->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $proyectos->links() }}
        </div>
        @endif
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const table = document.getElementById('proyectosTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        searchButton.addEventListener('click', function() {
            const searchText = searchInput.value.toLowerCase();
            
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent.toLowerCase();
                    if (cellText.includes(searchText)) {
                        found = true;
                        break;
                    }
                }
                
                if (found) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchButton.click();
            }
        });
    });
</script>
@endsection
@endsection