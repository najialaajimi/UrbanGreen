<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Projet;
use App\Models\Evenement;
use App\Models\Participation;
use App\Policies\ProjetPolicy;
use App\Policies\EvenementPolicy;
use App\Policies\ParticipationPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Projet::class => ProjetPolicy::class,
        Evenement::class => EvenementPolicy::class,
        Participation::class => ParticipationPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}