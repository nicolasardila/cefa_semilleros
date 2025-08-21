<?php

namespace App\Http\Controllers;

use App\Models\Semillero;
use App\Models\User;
use Illuminate\Http\Request;

class SemilleroController extends Controller
{
    public function index()
{
    $user = auth()->user();
    
    if ($user->isDirectora()) {
        $semilleros = Semillero::with('director')
            ->withCount(['integrantes', 'proyectos'])
            ->get();

        $directores = User::where('rol', 'director_grupo')->get();

        return view('directora.semilleros.index', compact('semilleros', 'directores'));
    } elseif ($user->isDirectorGrupo()) {
        $semilleros = $user->semillerosDirigidos()->withCount(['integrantes', 'proyectos'])->get();
        return view('director.semilleros.index', compact('semilleros'));
    }

    abort(403, 'No tiene permisos para ver semilleros');
}


    public function create()
    {
        $this->authorize('create', Semillero::class);
        
        $directores = User::where('rol', 'director_grupo')->get();
        return view('directora.semilleros.create', compact('directores'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Semillero::class);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'director_id' => 'required|exists:users,id'
        ]);
        
        Semillero::create($request->all());
        
        return redirect()->route('semilleros.index')->with('success', 'Semillero creado exitosamente');
    }

    public function show(Semillero $semillero)
{
    $this->authorize('view', $semillero);

    $semillero->load('director', 'proyectos.fases', 'integrantes.usuario');
    $user = auth()->user();

    if ($user->isDirectora()) {
        // Obtener todos los usuarios que sean directores
        $directores = User::where('rol', 'director_grupo')->get();
 // ajusta según tu campo de rol
        return view('directora.semilleros.show', compact('semillero', 'directores'));
    } elseif ($user->isDirectorGrupo()) {
        return view('director.semilleros.show', compact('semillero'));
    } elseif ($user->isAprendiz()) {
        return view('aprendiz.semilleros.show', compact('semillero'));
    }

    abort(403, 'No tiene permisos para ver este semillero');
}

    public function edit(Semillero $semillero)
    {
        $this->authorize('update', $semillero);
        
        $directores = User::where('rol', 'director_grupo')->get();
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.semilleros.edit', compact('semillero', 'directores'));
        } elseif ($user->isDirectorGrupo()) {
            return view('director.semilleros.edit', compact('semillero', 'directores'));
        }

        abort(403, 'No tiene permisos para editar semilleros');
    }

    public function update(Request $request, Semillero $semillero)
    {
        $this->authorize('update', $semillero);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'director_id' => 'required|exists:users,id'
        ]);
        
        $semillero->update($request->all());
        
        return redirect()->route('semilleros.index')->with('success', 'Semillero actualizado exitosamente');
    }

    public function destroy(Semillero $semillero)
{
    $this->authorize('delete', $semillero);

    // Eliminar integrantes asociados
    $semillero->integrantes()->delete();

    // Eliminar proyectos asociados y sus fases
    foreach ($semillero->proyectos as $proyecto) {
        $proyecto->fases()->delete(); // si quieres eliminar fases
        $proyecto->delete();
    }

    // Ahora sí eliminar el semillero
    $semillero->delete();

    return redirect()->route('semilleros.index')->with('success', 'Semillero eliminado exitosamente');
}



    public function misSemilleros()
    {
        $user = auth()->user();
        $semilleros = $user->semillerosDirigidos()->withCount('integrantes', 'proyectos')->get();
        
        return view('director.semilleros.mios', compact('semilleros'));
    }

    public function miSemillero()
    {
        $user = auth()->user();
        $integrante = $user->integrante;
        
        if (!$integrante) {
            return redirect()->route('home')->with('info', 'No perteneces a ningún semillero');
        }
        
        $semillero = $integrante->semillero;
        $semillero->load('director', 'integrantes.usuario', 'proyectos.fases');
        
        return view('aprendiz.semilleros.mio', compact('semillero'));
    }
}
