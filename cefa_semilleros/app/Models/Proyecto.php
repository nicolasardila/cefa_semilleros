<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'semillero_id',
        'director_id'
    ];

    public function semillero()
    {
        return $this->belongsTo(Semillero::class);
    }

    public function director()
    {
        return $this->belongsTo(User::class, 'director_id');
    }

    public function fases()
    {
        return $this->hasMany(Fase::class);
    }

    public function faseActual()
    {
        return $this->fases()->latest()->first();
    }
}