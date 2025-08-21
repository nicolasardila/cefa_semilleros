<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semillero extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'director_id'
    ];

    public function director()
    {
        return $this->belongsTo(User::class, 'director_id');
    }

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class);
    }

    public function integrantes()
    {
        return $this->hasMany(Integrante::class);
    }

    public function integrantesActivos()
    {
        return $this->integrantes()->where('activo', true);
    }
}