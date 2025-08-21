<?php

namespace App\Http\Controllers;

use App\Models\Integrante;
use App\Models\Semillero;
use App\Models\User;
use Illuminate\Http\Request;

class IntegranteController extends Controller
{
    public function index(Semillero $semillero)
{
    $this->authorize('viewAny', [Integrante::class, $semillero]);
    
    $integrantes = $semillero->integrantes()->with('usuario')->get();
    $user = auth()->user();

    // Traer aprendices que NO estén en este semillero
    $aprendices = User::where('rol', 'aprendiz')
        ->whereDoesntHave('integrante', function ($query) use ($semillero) {
            $query->where('semillero_id', $semillero->id);
        })
        ->get();

    if ($user->isDirectora()) {
        return view('directora.integrantes.index', compact('semillero', 'integrantes', 'aprendices'));
    } elseif ($user->isDirectorGrupo()) {
        return view('director.integrantes.index', compact('semillero', 'integrantes', 'aprendices'));
    } elseif ($user->isAprendiz()) {
        return view('aprendiz.integrantes.index', compact('semillero', 'integrantes', 'aprendices'));
    }

    abort(403, 'No tienes permisos para ver los integrantes');
}


    public function create(Semillero $semillero)
    {
        $this->authorize('create', [Integrante::class, $semillero]);
        
        $aprendices = User::where('rol', 'aprendiz')->whereDoesntHave('integrante')->get();
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.integrantes.create', compact('semillero', 'aprendices'));
        } elseif ($user->isDirectorGrupo()) {
            return view('director.integrantes.create', compact('semillero', 'aprendices'));
        }

        abort(403, 'No tienes permisos para agregar integrantes');
    }

    public function store(Request $request, Semillero $semillero)
    {
        $this->authorize('create', [Integrante::class, $semillero]);
        
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:integrantes,user_id,NULL,id,semillero_id,' . $semillero->id,
            'fecha_ingreso' => 'required|date'
        ]);
        
        Integrante::create([
            'user_id' => $request->user_id,
            'semillero_id' => $semillero->id,
            'fecha_ingreso' => $request->fecha_ingreso,
            'activo' => true
        ]);
        
        return redirect()->route('semilleros.integrantes.index', $semillero)->with('success', 'Integrante agregado exitosamente');
    }

    public function show(Integrante $integrante)
    {
        $this->authorize('view', $integrante);
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.integrantes.show', compact('integrante'));
        } elseif ($user->isDirectorGrupo()) {
            return view('director.integrantes.show', compact('integrante'));
        } elseif ($user->isAprendiz()) {
            return view('aprendiz.integrantes.show', compact('integrante'));
        }

        abort(403, 'No tienes permisos para ver este integrante');
    }

    public function edit(Integrante $integrante)
    {
        $this->authorize('update', $integrante);
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.integrantes.edit', compact('integrante'));
        } elseif ($user->isDirectorGrupo()) {
            return view('director.integrantes.edit', compact('integrante'));
        }

        abort(403, 'No tienes permisos para editar integrantes');
    }

    public function update(Request $request, Integrante $integrante)
    {
        $this->authorize('update', $integrante);
        
        $request->validate([
            'activo' => 'required|boolean',
            'fecha_retiro' => 'nullable|date|required_if:activo,false'
        ]);
        
        $integrante->update($request->all());
        
        return redirect()->route('semilleros.integrantes.index', $integrante->semillero)->with('success', 'Integrante actualizado exitosamente');
    }

    public function destroy(Integrante $integrante)
    {
        $this->authorize('delete', $integrante);
        
        $integrante->delete();
        
        return redirect()->route('semilleros.integrantes.index', $integrante->semillero)->with('success', 'Integrante eliminado exitosamente');
    }
}
