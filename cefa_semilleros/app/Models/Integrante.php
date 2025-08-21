<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Integrante extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'semillero_id',
        'activo',
        'fecha_ingreso',
        'fecha_retiro'
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_retiro' => 'date',
        'activo' => 'boolean'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function semillero()
    {
        return $this->belongsTo(Semillero::class);
    }
}