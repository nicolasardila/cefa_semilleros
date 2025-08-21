<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Integrante;
use App\Models\Semillero;
use Illuminate\Auth\Access\HandlesAuthorization;

class IntegrantePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user, Semillero $semillero)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $semillero->director_id === $user->id;
        }
        
        return false;
    }

    public function view(User $user, Integrante $integrante)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $integrante->semillero->director_id === $user->id;
        }
        
        return $integrante->user_id === $user->id;
    }

    public function create(User $user, Semillero $semillero)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $semillero->director_id === $user->id;
        }
        
        return false;
    }

    public function update(User $user, Integrante $integrante)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $integrante->semillero->director_id === $user->id;
        }
        
        return false;
    }

    public function delete(User $user, Integrante $integrante)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $integrante->semillero->director_id === $user->id;
        }
        
        return false;
    }
}