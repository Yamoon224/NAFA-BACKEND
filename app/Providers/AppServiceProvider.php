<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Sms\LogSmsGateway;
use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SmsGateway::class, LogSmsGateway::class);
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

        Gate::define('gererCompta', fn (User $user) => $user->can('cpt.parametrage.gerer'));
        Gate::define('saisirEcriture', fn (User $user) => $user->can('cpt.ecritures.saisir'));

        Gate::define('gererFournisseurs', fn (User $user) => $user->can('achats.fournisseurs.gerer'));
        Gate::define('creerDemandeAchat', fn (User $user) => $user->can('achats.demandes.creer'));
        Gate::define('validerDemandeAchat', fn (User $user) => $user->can('achats.demandes.valider'));
        Gate::define('gererCommandes', fn (User $user) => $user->can('achats.commandes.gerer'));
        Gate::define('gererReceptions', fn (User $user) => $user->can('achats.receptions.gerer'));

        Gate::define('gererClients', fn (User $user) => $user->can('ventes.clients.gerer'));
        Gate::define('gererDevis', fn (User $user) => $user->can('ventes.devis.gerer'));
        Gate::define('gererFactures', fn (User $user) => $user->can('ventes.factures.gerer'));
        Gate::define('gererPaiements', fn (User $user) => $user->can('ventes.paiements.gerer'));

        Gate::define('gererTickets', fn (User $user) => $user->can('support.tickets.gerer'));
    }
}
