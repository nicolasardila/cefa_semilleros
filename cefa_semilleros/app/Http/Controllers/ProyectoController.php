<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Semillero;
use App\Models\Fase;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    public function index()
{
    $user = auth()->user();
    
    if ($user->isDirectora()) {
        $proyectos = Proyecto::with('semillero', 'director', 'fases')->paginate(10);
        $semilleros = Semillero::all(); // 🔹 Agregar todos los semilleros
        return view('directora.proyectos.index', compact('proyectos', 'semilleros'));
    } elseif ($user->isDirectorGrupo()) {
        $proyectos = $user->proyectosDirigidos()->with('semillero', 'fases')->paginate(10);
        $semilleros = $user->semillerosDirigidos()->get(); // 🔹 Solo los del director
        return view('director.proyectos.index', compact('proyectos', 'semilleros'));
    } elseif ($user->isAprendiz()) {
        $integrante = $user->integrante;
        $proyectos = $integrante
            ? $integrante->semillero->proyectos()->with('fases')->paginate(10)
            : collect();
        return view('aprendiz.proyectos.index', compact('proyectos'));
    }

    abort(403, 'No tiene permisos para ver proyectos');
}




    public function create()
    {
        $this->authorize('create', Proyecto::class);
        
        $user = auth()->user();
        
        if ($user->isDirectora()) {
            $semilleros = Semillero::all();
            return view('directora.proyectos.create', compact('semilleros'));
        } elseif ($user->isDirectorGrupo()) {
            $semilleros = $user->semillerosDirigidos;
            return view('director.proyectos.create', compact('semilleros'));
        }

        abort(403, 'No tiene permisos para crear proyectos');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Proyecto::class);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'semillero_id' => 'required|exists:semilleros,id'
        ]);
        
        $proyecto = new Proyecto($request->all());
        $proyecto->director_id = auth()->id();
        $proyecto->save();
        
        // Crear la fase inicial (propuesta)
        Fase::create([
            'proyecto_id' => $proyecto->id,
            'fase' => 'propuesta',
            'fecha_inicio' => now(),
            'observaciones' => 'Fase inicial del proyecto'
        ]);
        
        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado exitosamente');
    }

    public function show(Proyecto $proyecto)
{
    $this->authorize('view', $proyecto);
    
    $proyecto->load('semillero', 'director', 'fases');
    $user = auth()->user();

    if ($user->isDirectora()) {
        $semilleros = Semillero::all();
        return view('directora.proyectos.show', compact('proyecto', 'semilleros'));
    } elseif ($user->isDirectorGrupo()) {
        $semilleros = $user->semillerosDirigidos;
        return view('director.proyectos.show', compact('proyecto', 'semilleros'));
    } elseif ($user->isAprendiz()) {
        // Opcional: si el aprendiz no necesita todos los semilleros, no hace falta pasarlos
        return view('aprendiz.proyectos.show', compact('proyecto'));
    }

    abort(403, 'No tiene permisos para ver este proyecto');
}

    public function edit(Proyecto $proyecto)
    {
        $this->authorize('update', $proyecto);
        
        $user = auth()->user();
        
        if ($user->isDirectora()) {
            $semilleros = Semillero::all();
            return view('directora.proyectos.edit', compact('proyecto', 'semilleros'));
        } elseif ($user->isDirectorGrupo()) {
            $semilleros = $user->semillerosDirigidos;
            return view('director.proyectos.edit', compact('proyecto', 'semilleros'));
        }

        abort(403, 'No tiene permisos para editar proyectos');
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $this->authorize('update', $proyecto);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'semillero_id' => 'required|exists:semilleros,id'
        ]);
        
        $proyecto->update($request->all());
        
        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado exitosamente');
    }

    public function destroy(Proyecto $proyecto)
{
    $this->authorize('delete', $proyecto);

    // Eliminar fases asociadas
    $proyecto->fases()->delete();

    // Ahora sí se puede eliminar el proyecto
    $proyecto->delete();

    return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado exitosamente');
}


    public function avanzarFase(Proyecto $proyecto, Request $request)
    {
        $this->authorize('update', $proyecto);
        
        $faseActual = $proyecto->faseActual();
        
        // Finalizar fase actual
        if ($faseActual) {
            $faseActual->update([
                'fecha_fin' => now(),
                'observaciones' => $request->observaciones_actual ?? $faseActual->observaciones
            ]);
        }
        
        // Determinar siguiente fase
        $fases = ['propuesta', 'analisis', 'diseno', 'desarrollo', 'prueba', 'implantacion'];
        $indiceActual = array_search($faseActual->fase, $fases);
        $siguienteFase = $fases[$indiceActual + 1] ?? null;
        
        if ($siguienteFase) {
            Fase::create([
                'proyecto_id' => $proyecto->id,
                'fase' => $siguienteFase,
                'fecha_inicio' => now(),
                'observaciones' => $request->observaciones_nueva ?? 'Inicio de nueva fase'
            ]);
            
            return redirect()->back()->with('success', 'Proyecto avanzado a la fase de ' . $siguienteFase);
        }
        
        return redirect()->back()->with('info', 'El proyecto ya está en su fase final');
    }

    public function misProyectos()
    {
        $user = auth()->user();
        $integrante = $user->integrante;
        
        if (!$integrante) {
            return redirect()->route('home')->with('info', 'No perteneces a ningún semillero');
        }
        
        $proyectos = $integrante->semillero->proyectos()->with('fases', 'director')->get();
        
        return view('aprendiz.proyectos.mios', compact('proyectos'));
    }
}
