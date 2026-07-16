<?php

namespace App\Policies;

use App\Models\CongeAbsence;
use App\Models\User;

class CongeAbsencePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, CongeAbsence $congeAbsence): bool
    {
        return $user->can('rh.conges.voir')
            || $congeAbsence->employe->user_id === $user->id
            || ($congeAbsence->employe->manager?->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->can('rh.conges.demander') || $user->can('rh.employes.gerer');
    }

    public function update(User $user, CongeAbsence $congeAbsence): bool
    {
        return $congeAbsence->statut === 'brouillon' && $congeAbsence->employe->user_id === $user->id;
    }

    public function validerManager(User $user, CongeAbsence $congeAbsence): bool
    {
        return $user->can('rh.conges.valider_manager')
            && $congeAbsence->employe->manager?->user_id === $user->id;
    }

    public function validerRh(User $user, CongeAbsence $congeAbsence): bool
    {
        return $user->can('rh.conges.valider_rh');
    }

    public function refuser(User $user, CongeAbsence $congeAbsence): bool
    {
        return $this->validerManager($user, $congeAbsence) || $this->validerRh($user, $congeAbsence);
    }
}
