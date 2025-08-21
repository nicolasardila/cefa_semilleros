<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestión de Semilleros - CEFA')</title>
    <!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @yield('styles')

    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .nav-link {
            color: #495057;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            color: #0d6efd;
            background-color: #e9ecef;
        }
        .card-dashboard {
            transition: transform 0.2s;
        }
        .card-dashboard:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .phase-badge {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
        }
        .calendar-event {
            border-left: 4px solid #0d6efd;
            padding-left: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    @if(!Route::is('login') && !Route::is('register'))
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            @auth
            <div class="col-md-3 col-lg-2 sidebar d-md-block collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="text-primary">CEFA Semilleros</h5>
                        <small class="text-muted">{{ auth()->user()->name }}</small>
                        <br>
                        <span class="badge bg-{{ auth()->user()->rol == 'directora' ? 'danger' : (auth()->user()->rol == 'director_grupo' ? 'warning' : 'success') }}">
                            {{ ucfirst(str_replace('_', ' ', auth()->user()->rol)) }}
                        </span>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>
                        @if(auth()->user()->rol == 'directora' || auth()->user()->rol == 'director_grupo')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('semilleros*') ? 'active' : '' }}" href="{{ route('semilleros.index') }}">
                                <i class="fas fa-seedling me-2"></i> Semilleros
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('proyectos*') ? 'active' : '' }}" href="{{ route('proyectos.index') }}">
                                <i class="fas fa-project-diagram me-2"></i> Proyectos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('eventos*') ? 'active' : '' }}" href="{{ route('eventos.index') }}">
                                <i class="fas fa-calendar-alt me-2"></i> Eventos
                            </a>
                        </li>
                        @if(auth()->user()->rol == 'directora')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('reportes') ? 'active' : '' }}" href="{{ route('reportes') }}">
                                <i class="fas fa-chart-bar me-2"></i> Reportes
                            </a>
                        </li>
                        @endif
                    </ul>

                    <hr>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            
            @endauth

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>
    @else
        <!-- Si es login o register, solo mostramos el contenido sin sidebar -->
        @yield('content')
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openModal(modalId) {
            var myModal = new bootstrap.Modal(document.getElementById(modalId));
            myModal.show();
        }

        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
