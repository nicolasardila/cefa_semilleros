<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Semillero;
use App\Models\Proyecto;
use App\Models\Evento;
use App\Models\Integrante;
use App\Policies\SemilleroPolicy;
use App\Policies\ProyectoPolicy;
use App\Policies\EventoPolicy;
use App\Policies\IntegrantePolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Semillero::class => SemilleroPolicy::class,
        Proyecto::class => ProyectoPolicy::class,
        Evento::class => EventoPolicy::class,
        Integrante::class => IntegrantePolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}