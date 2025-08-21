<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Semillero;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
{
    $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];

    $proyectos = Proyecto::with(['semillero', 'director', 'fases'])->get();

    // Inicializar array con todas las fases
    $proyectosPorFase = collect($fases)->mapWithKeys(function($fase) use ($proyectos) {
        $proyectosEnFase = $proyectos->filter(function($proyecto) use ($fase) {
            $faseActual = $proyecto->fases->last(); // última fase del proyecto
            return $faseActual && $faseActual->fase === $fase;
        });
        return [$fase => $proyectosEnFase];
    });

    $semillerosConProyectos = Semillero::withCount('proyectos')->get();

    return view('directora.reportes.index', compact('proyectosPorFase', 'semillerosConProyectos'));
}


}

