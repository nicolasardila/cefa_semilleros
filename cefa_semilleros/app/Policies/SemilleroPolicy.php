<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Semillero;
use Illuminate\Auth\Access\HandlesAuthorization;

class SemilleroPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->isDirectora() || $user->isDirectorGrupo();
    }

    public function view(User $user, Semillero $semillero)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $semillero->director_id === $user->id;
        }
        
        return false;
    }

    public function create(User $user)
    {
        return $user->isDirectora() || $user->isDirectorGrupo();
    }

    public function update(User $user, Semillero $semillero)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        if ($user->isDirectorGrupo()) {
            return $semillero->director_id === $user->id;
        }
        
        return false;
    }

    public function delete(User $user, Semillero $semillero)
    {
        return $user->isDirectora();
    }
}