@extends('layouts.app')

@section('title', 'Página No Encontrada')

@section('content')
<div class="text-center">
    <div class="mb-4">
        <i class="fas fa-exclamation-triangle fa-5x text-warning"></i>
    </div>
    <h1 class="display-4 fw-bold text-warning">404</h1>
    <h2 class="mb-4">Página No Encontrada</h2>
    <p class="lead mb-4">La página que estás buscando no existe.</p>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-home me-2"></i>Volver al Inicio
        </a>
        <a href="javascript:history.back()" class="btn btn-outline-primary btn-lg">
            <i class="fas fa-arrow-left me-2"></i>Volver Atrás
        </a>
    </div>
</div>
@endsection