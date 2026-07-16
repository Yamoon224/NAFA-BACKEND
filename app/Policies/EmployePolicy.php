<?php

namespace App\Policies;

use App\Models\Employe;
use App\Models\User;

class EmployePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('rh.employes.voir');
    }

    public function view(User $user, Employe $employe): bool
    {
        return $user->can('rh.employes.voir')
            || $employe->user_id === $user->id
            || ($employe->manager?->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->can('rh.employes.gerer');
    }

    public function update(User $user, Employe $employe): bool
    {
        return $user->can('rh.employes.gerer');
    }

    public function delete(User $user, Employe $employe): bool
    {
        return $user->can('rh.employes.gerer');
    }
}
