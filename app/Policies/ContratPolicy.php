<?php

namespace App\Policies;

use App\Models\Contrat;
use App\Models\User;

class ContratPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('rh.employes.voir');
    }

    public function view(User $user, Contrat $contrat): bool
    {
        return $user->can('rh.employes.voir') || $contrat->employe->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('rh.contrats.gerer');
    }

    public function update(User $user, Contrat $contrat): bool
    {
        return $user->can('rh.contrats.gerer');
    }

    public function delete(User $user, Contrat $contrat): bool
    {
        return $user->can('rh.contrats.gerer');
    }
}
