@extends('layouts.app')

@section('title', 'Acceso Denegado')

@section('content')
<div class="text-center">
    <div class="mb-4">
        <i class="fas fa-ban fa-5x text-danger"></i>
    </div>
    <h1 class="display-4 fw-bold text-danger">403</h1>
    <h2 class="mb-4">Acceso Denegado</h2>
    <p class="lead mb-4">No tienes permisos para acceder a esta página.</p>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-home me-2"></i>Volver al Inicio
        </a>
        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-dashboard me-2"></i>Ir al Dashboard
        </a>
    </div>
</div>
@endsection