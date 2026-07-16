<?php

namespace App\Policies;

use App\Models\Entreprise;
use App\Models\User;

class EntreprisePolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Entreprise $entreprise): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Entreprise $entreprise): bool
    {
        return false;
    }

    public function delete(User $user, Entreprise $entreprise): bool
    {
        return false;
    }
}
