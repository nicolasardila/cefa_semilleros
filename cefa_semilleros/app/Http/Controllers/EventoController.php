<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index()
{
    $user = auth()->user();

    $eventos = Evento::with('usuario')->get(); // Todos los eventos

    if ($user->isDirectora()) {
        return view('directora.eventos.index', compact('eventos'));
    } elseif ($user->isDirectorGrupo()) {
        return view('director.eventos.index', compact('eventos'));
    } elseif ($user->isAprendiz()) {
        return view('aprendiz.eventos.index', compact('eventos'));
    }

    abort(403, 'No tienes permisos para ver los eventos');
}



    public function create()
    {
        $this->authorize('create', Evento::class);
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.eventos.create');
        } elseif ($user->isDirectorGrupo()) {
            return view('director.eventos.create');
        }

        abort(403, 'No tienes permisos para crear eventos');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Evento::class);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio'
        ]);

        Evento::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('eventos.index')->with('success', 'Evento creado exitosamente');
    }

    public function show(Evento $evento)
    {
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.eventos.show', compact('evento'));
        } elseif ($user->isDirectorGrupo()) {
            return view('director.eventos.show', compact('evento'));
        } elseif ($user->isAprendiz()) {
            return view('aprendiz.eventos.show', compact('evento'));
        }

        abort(403, 'No tienes permisos para ver este evento');
    }

    public function edit(Evento $evento)
    {
        $this->authorize('update', $evento);
        $user = auth()->user();

        if ($user->isDirectora()) {
            return view('directora.eventos.edit', compact('evento'));
        } elseif ($user->isDirectorGrupo()) {
            return view('director.eventos.edit', compact('evento'));
        }

        abort(403, 'No tienes permisos para editar eventos');
    }

    public function update(Request $request, Evento $evento)
    {
        $this->authorize('update', $evento);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio'
        ]);

        $evento->update($request->all());

        return redirect()->route('eventos.index')->with('success', 'Evento actualizado exitosamente');
    }

    public function destroy(Evento $evento)
    {
        $this->authorize('delete', $evento);

        $evento->delete();

        return redirect()->route('eventos.index')->with('success', 'Evento eliminado exitosamente');
    }
    public function calendar()
    {
        $eventos = Evento::with('usuario')
            ->orderBy('fecha_inicio', 'asc')
            ->get();

        return view('eventos.calendar', compact('eventos'));
    }
}
