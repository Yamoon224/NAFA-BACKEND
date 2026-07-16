<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(fn (User $user) => $user->est_super_admin ? true : null);

        Gate::define('gererParametresEntreprise', fn (User $user) => $user->can('entreprise.parametres.gerer'));
        Gate::define('gererUtilisateurs', fn (User $user) => $user->can('entreprise.utilisateurs.gerer'));
        Gate::define('gererRegleHoraire', fn (User $user) => $user->can('presence.gerer_regles'));
    }
}
