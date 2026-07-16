<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->can('support.tickets.voir_tous')
            || $ticket->demandeur_id === $user->id
            || $ticket->assigne_a_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('support.tickets.creer');
    }
}
