<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'rol'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación: Un usuario puede ser director de varios semilleros
    public function semillerosDirigidos()
    {
        return $this->hasMany(Semillero::class, 'director_id');
    }

    // Relación: Un usuario puede ser director de varios proyectos
    public function proyectosDirigidos()
    {
        return $this->hasMany(Proyecto::class, 'director_id');
    }

    // Relación: Un usuario puede pertenecer a varios semilleros (a través de integrantes)
    public function semilleros()
    {
        return $this->belongsToMany(Semillero::class, 'integrantes')
                    ->withPivot('activo', 'fecha_ingreso', 'fecha_retiro')
                    ->withTimestamps();
    }

    // Relación: Un usuario puede crear varios eventos
    public function eventos()
    {
        return $this->hasMany(Evento::class);
    }

    // Verificar si el usuario es directora
    public function isDirectora()
    {
        return $this->rol === 'directora';
    }

    // Verificar si el usuario es director de grupo
    public function isDirectorGrupo()
    {
        return $this->rol === 'director_grupo';
    }

    // Verificar si el usuario es aprendiz
    public function isAprendiz()
    {
        return $this->rol === 'aprendiz';
    }
    public function integrante()
{
    return $this->hasOne(Integrante::class, 'user_id');
}

}