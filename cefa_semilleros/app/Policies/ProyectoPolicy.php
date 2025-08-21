<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Proyecto;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProyectoPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true; // Todos los usuarios autenticados pueden ver proyectos
    }

    public function view(User $user, Proyecto $proyecto)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $proyecto->director_id === $user->id;
        }
        
        if ($user->isAprendiz()) {
            $integrante = $user->integrante;
            return $integrante && $integrante->semillero_id === $proyecto->semillero_id;
        }
        
        return false;
    }

    public function create(User $user)
    {
        return $user->isDirectora() || $user->isDirectorGrupo();
    }

    public function update(User $user, Proyecto $proyecto)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $proyecto->director_id === $user->id;
        }
        
        return false;
    }

    public function delete(User $user, Proyecto $proyecto)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $proyecto->director_id === $user->id;
        }
        
        return false;
    }
}