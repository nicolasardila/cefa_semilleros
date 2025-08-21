@extends('layouts.guest')

@section('title', 'Error del Servidor')

@section('content')
<div class="text-center">
    <div class="mb-4">
        <i class="fas fa-exclamation-circle fa-5x text-danger"></i>
    </div>
    <h1 class="display-4 fw-bold text-danger">500</h1>
    <h2 class="mb-4">Error del Servidor</h2>
    <p class="lead mb-4">Ha ocurrido un error interno en el servidor.</p>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-home me-2"></i>Volver al Inicio
        </a>
        <button onclick="window.location.reload()" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-redo me-2"></i>Reintentar
        </button>
    </div>
</div>
@endsection