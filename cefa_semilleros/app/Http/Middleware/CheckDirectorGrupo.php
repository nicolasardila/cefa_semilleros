<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckDirectorGrupo
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isDirectorGrupo()) {
            return $next($request);
        }

        return redirect('/home')->with('error', 'No tienes permisos para acceder a esta sección.');
    }
}