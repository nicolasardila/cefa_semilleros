<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semillero;
use App\Models\Proyecto;
use App\Models\Evento;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isDirectora()) {
            $semilleros = Semillero::count();
            $proyectos = Proyecto::count();
            $eventos = Evento::where('fecha_inicio', '>=', now())->orderBy('fecha_inicio', 'asc')->take(5)->get();
            
            return view('home', compact('semilleros', 'proyectos', 'eventos'));
        }
        
        if ($user->isDirectorGrupo()) {
            $semilleros = $user->semillerosDirigidos()->count();
            $proyectos = $user->proyectosDirigidos()->count();
            $misProyectos = $user->proyectosDirigidos()->with('fases')->get();
            $eventos = Evento::where('fecha_inicio', '>=', now())->orderBy('fecha_inicio', 'asc')->take(5)->get();
            
            return view('home', compact('semilleros', 'proyectos', 'misProyectos', 'eventos'));
        }
        
        if ($user->isAprendiz()) {
            $integrante = $user->integrante;
            $semillero = $integrante ? $integrante->semillero : null;
            $proyectos = $semillero ? $semillero->proyectos()->with('fases')->get() : collect();
            $eventos = Evento::where('fecha_inicio', '>=', now())->orderBy('fecha_inicio', 'asc')->take(5)->get();
            
            return view('home', compact('semillero', 'proyectos', 'eventos'));
        }
        
        
        return view('home');
    }
    public function reportes()
{
    if (!auth()->user()->isDirectora()) {
        abort(403, 'No tiene permisos para ver reportes');
    }

    // Cargar proyectos con sus fases, semillero y director
    $proyectos = Proyecto::with(['fases', 'semillero', 'director'])->get();

    // Agrupar proyectos por su fase actual
    $proyectosPorFase = $proyectos->groupBy(function ($proyecto) {
        $faseActual = $proyecto->faseActual(); // usar método
        return $faseActual ? $faseActual->fase : 'sin_fase';
    });

    // Obtener semilleros con cantidad de proyectos
    $semillerosConProyectos = Semillero::withCount('proyectos')->get();

    return view('directora.reportes.index', compact('proyectosPorFase', 'semillerosConProyectos'));
}


}