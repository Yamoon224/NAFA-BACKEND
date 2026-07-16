<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;
use Spatie\Permission\PermissionRegistrar;

class TicketEscalationService
{
    private const ORDRE_PRIORITE = ['basse', 'normale', 'haute', 'urgente'];

    public function __construct(
        private readonly NotificationService $notificationService,
        private readonly PermissionRegistrar $permissionRegistrar,
    ) {
    }

    /**
     * Escalade les tickets non pris en charge dans le délai de leur
     * catégorie (§5.8) : priorité relevée d'un cran et agents support
     * notifiés. Retourne le nombre de tickets escaladés.
     */
    public function escaladerTicketsEnRetard(): int
    {
        $tickets = Ticket::query()
            ->where('statut', 'nouveau')
            ->whereNull('escalade_le')
            ->with('categorie')
            ->get()
            ->filter(fn (Ticket $ticket) => $ticket->estEnRetardPriseEnCharge());

        foreach ($tickets as $ticket) {
            $this->escalader($ticket);
        }

        return $tickets->count();
    }

    private function escalader(Ticket $ticket): void
    {
        $indexActuel = array_search($ticket->priorite, self::ORDRE_PRIORITE, true);
        $nouvellePriorite = self::ORDRE_PRIORITE[min($indexActuel + 1, count(self::ORDRE_PRIORITE) - 1)];

        $ticket->update([
            'priorite' => $nouvellePriorite,
            'escalade_le' => now(),
        ]);

        $previousTeamId = $this->permissionRegistrar->getPermissionsTeamId();
        $this->permissionRegistrar->setPermissionsTeamId($ticket->entreprise_id);

        $agents = User::where('entreprise_id', $ticket->entreprise_id)
            ->permission('support.tickets.gerer')
            ->get();

        foreach ($agents as $agent) {
            $this->notificationService->notifier(
                $agent,
                'ticket_escalade',
                "Ticket {$ticket->reference} escaladé",
                "Non pris en charge dans le délai. Priorité relevée à « {$nouvellePriorite} ».",
            );
        }

        $this->permissionRegistrar->setPermissionsTeamId($previousTeamId);
    }
}
