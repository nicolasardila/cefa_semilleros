@extends('layouts.app')

@section('title', 'Reportes de Avance')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2">Reportes de Avance</h1>
    <div class="btn-group">
        <button class="btn btn-outline-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i> Imprimir
        </button>
        <button class="btn btn-outline-success" id="exportExcel">
            <i class="fas fa-file-excel me-1"></i> Exportar
        </button>
    </div>
</div>

<div class="row mb-4">
    <!-- Proyectos por Fase -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 rounded">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Proyectos por Fase</h5>
            </div>
            <div class="card-body">
                <canvas id="fasesChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Proyectos por Semillero -->
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border-0 rounded">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Proyectos por Semillero</h5>
            </div>
            <div class="card-body">
                <canvas id="semillerosChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Detalle de Proyectos -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Detalle de Proyectos por Fase</h5>
            </div>
            <div class="card-body" id="tablaProyectos">
                @foreach($proyectosPorFase as $fase => $proyectos)
                <div class="mb-4">
                    <h6 class="text-uppercase text-primary d-flex justify-content-between align-items-center mb-3">
                        {{ ucfirst(str_replace('_', ' ', $fase)) }}
                        <span class="badge bg-primary">{{ $proyectos->count() }}</span>
                    </h6>

                    @if($proyectos->count() > 0)
                    <div class="table-responsive shadow-sm rounded">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Proyecto</th>
                                    <th>Semillero</th>
                                    <th>Director</th>
                                    <th>Inicio</th>
                                    <th>Avance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proyectos as $proyecto)
                                @php
                                    $totalFases = $proyecto->fases->count();
                                    $faseIndex = $proyecto->faseActual() ? $proyecto->fases->search($proyecto->faseActual()) : null;
                                    $avance = ($totalFases > 0 && $faseIndex !== false) ? (($faseIndex + 1) * 100 / $totalFases) : 0;
                                    $color = $avance < 30 ? 'bg-danger' : ($avance < 70 ? 'bg-warning' : 'bg-success');
                                @endphp
                                <tr>
                                    <td>{{ $proyecto->nombre }}</td>
                                    <td>{{ $proyecto->semillero->nombre }}</td>
                                    <td>{{ $proyecto->director->name }}</td>
                                    <td>{{ $proyecto->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $color }}" role="progressbar" style="width: {{ round($avance) }}%" title="{{ round($avance) }}%">
                                                {{ round($avance) }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted mt-2">No hay proyectos en esta fase.</p>
                    @endif
                </div>
                <hr class="my-3">
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Mejora para impresión incluyendo gráficos */
@media print {
    body * {
        visibility: hidden;
    }

    /* Mostrar el contenido principal que queremos imprimir */
    #tablaProyectos, 
    #tablaProyectos *, 
    #fasesChart, 
    #fasesChart *, 
    #semillerosChart, 
    #semillerosChart * {
        visibility: visible;
    }

    /* Posicionar todo correctamente */
    #tablaProyectos, #fasesChart, #semillerosChart {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        margin-bottom: 20px;
        page-break-inside: avoid;
    }

    canvas {
        max-width: 100% !important;
        height: auto !important;
        page-break-inside: avoid;
    }
}
</style>
@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fasesCtx = document.getElementById('fasesChart').getContext('2d');
    const semillerosCtx = document.getElementById('semillerosChart').getContext('2d');

    const todasFases = ['Propuesta', 'Analisis', 'Diseno', 'Desarrollo', 'Prueba', 'Implantacion'];
    const proyectosPorFaseData = {};
    todasFases.forEach(f => proyectosPorFaseData[f] = 0);

    @foreach($proyectosPorFase as $fase => $proyectos)
        proyectosPorFaseData['{{ ucfirst($fase) }}'] = {{ $proyectos->count() }};
    @endforeach

    // Gráfico de fases con colores personalizados
    new Chart(fasesCtx, {
        type: 'bar',
        data: {
            labels: todasFases,
            datasets: [{
                label: 'Cantidad de Proyectos',
                data: Object.values(proyectosPorFaseData),
                backgroundColor: ['#0d6efd','#6f42c1','#fd7e14','#198754','#dc3545','#20c997'],
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, stepSize: 1 } }
        }
    });

    // Gráfico de semilleros
    new Chart(semillerosCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($semillerosConProyectos->pluck('nombre')) !!},
            datasets: [{
                label: 'Proyectos por Semillero',
                data: {!! json_encode($semillerosConProyectos->pluck('proyectos_count')) !!},
                backgroundColor: ['#0d6efd','#6f42c1','#fd7e14','#198754','#dc3545','#20c997','#0dd0f0','#ffc107'],
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'right' } }
        }
    });

    // Exportar a Excel
   document.getElementById('exportExcel').addEventListener('click', () => {
    // Crear un libro de Excel
    const wb = XLSX.utils.book_new();
    wb.Props = {
        Title: "Reporte de Avance de Proyectos",
        Author: "Sistema CEFA",
        CreatedDate: new Date()
    };

    // Crear array de cabeceras
    const headers = ["Fase", "Proyecto", "Semillero", "Director", "Inicio", "Avance (%)"];

    // Recorrer todas las fases y proyectos
    const allData = [headers];

    @foreach($proyectosPorFase as $fase => $proyectos)
        @foreach($proyectos as $proyecto)
            @php
                $totalFases = $proyecto->fases->count();
                $faseIndex = $proyecto->faseActual() ? $proyecto->fases->search($proyecto->faseActual()) : null;
                $avance = ($totalFases > 0 && $faseIndex !== false) ? (($faseIndex + 1) * 100 / $totalFases) : 0;
            @endphp
            allData.push([
                "{{ ucfirst($fase) }}",
                "{{ $proyecto->nombre }}",
                "{{ $proyecto->semillero->nombre }}",
                "{{ $proyecto->director->name }}",
                "{{ $proyecto->created_at->format('d/m/Y') }}",
                {{ round($avance) }}
            ]);
        @endforeach
    @endforeach

    // Convertir a hoja de Excel
    const ws = XLSX.utils.aoa_to_sheet(allData);

    // Formato de celdas: cabecera con fondo azul y texto blanco
    const range = XLSX.utils.decode_range(ws['!ref']);
    for (let C = range.s.c; C <= range.e.c; ++C) {
        const cell_address = {c:C, r:0};
        const cell_ref = XLSX.utils.encode_cell(cell_address);
        if(!ws[cell_ref]) continue;
        ws[cell_ref].s = {
            font: { bold: true, color: {rgb: "FFFFFFFF"} },
            fill: { fgColor: {rgb: "FF0D6EFD"} },
            alignment: { horizontal: "center" }
        };
    }

    // Colorear celdas de Avance según porcentaje
    for (let R = 1; R <= range.e.r; R++) {
        const cell_ref = XLSX.utils.encode_cell({c:5, r:R}); // columna Avance
        const value = ws[cell_ref].v;
        if(value < 30){
            ws[cell_ref].s = {fill:{fgColor:{rgb:"FFDC3545"}}};
        } else if(value < 70){
            ws[cell_ref].s = {fill:{fgColor:{rgb:"FFFFC107"}}};
        } else {
            ws[cell_ref].s = {fill:{fgColor:{rgb:"FF198754"}}};
        }
    }

    // Ajustar anchos de columnas
    ws['!cols'] = [
        {wpx:100}, // Fase
        {wpx:180}, // Proyecto
        {wpx:150}, // Semillero
        {wpx:150}, // Director
        {wpx:90},  // Inicio
        {wpx:80}   // Avance
    ];

    XLSX.utils.book_append_sheet(wb, ws, "Todos los Proyectos");

    // Guardar archivo con fecha
    const fecha = new Date().toISOString().slice(0,10);
    XLSX.writeFile(wb, `Reporte_Proyectos_Completo_${fecha}.xlsx`);
});


});
</script>
@endsection
