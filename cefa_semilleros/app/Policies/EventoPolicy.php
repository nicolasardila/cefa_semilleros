<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Evento;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventoPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true; // Todos los usuarios autenticados pueden ver eventos
    }

    public function view(User $user, Evento $evento)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->isDirectora() || $user->isDirectorGrupo();
    }

    public function update(User $user, Evento $evento)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        return $evento->user_id === $user->id;
    }

    public function delete(User $user, Evento $evento)
    {
        if ($user->isDirectora()) {
            return true;
        }
        
        return $evento->user_id === $user->id;
    }
}