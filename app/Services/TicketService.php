<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;

class TicketService
{
    public function __construct(private readonly NotificationService $notificationService)
    {
    }

    public function creer(int $entrepriseId, array $data, User $demandeur): Ticket
    {
        return Ticket::create([
            'entreprise_id' => $entrepriseId,
            'categorie_id' => $data['categorie_id'] ?? null,
            'demandeur_id' => $demandeur->id,
            'sujet' => $data['sujet'],
            'description' => $data['description'] ?? null,
            'priorite' => $data['priorite'] ?? 'normale',
            'statut' => 'nouveau',
            'origine' => 'interne',
            'reference' => $this->prochaineReference($entrepriseId),
            'ouvert_le' => now(),
        ]);
    }

    /**
     * Fait évoluer le statut d'un ticket en tenant à jour les horodatages de
     * SLA : le compteur se déclenche à l'ouverture et se suspend tant que le
     * ticket est « en attente » (règle de gestion §5.8).
     */
    public function changerStatut(Ticket $ticket, string $nouveauStatut, ?int $assigneAId = null): Ticket
    {
        $ancienStatut = $ticket->statut;
        $ancienAssigne = $ticket->assigne_a_id;
        $donnees = ['statut' => $nouveauStatut];

        if ($assigneAId !== null) {
            $donnees['assigne_a_id'] = $assigneAId;
        }

        if ($nouveauStatut === 'en_cours' && $ticket->premiere_prise_en_charge_le === null) {
            $donnees['premiere_prise_en_charge_le'] = now();
        }

        if ($ancienStatut === 'en_attente' && $nouveauStatut !== 'en_attente' && $ticket->mis_en_attente_le !== null) {
            $donnees['temps_attente_minutes'] = $ticket->temps_attente_minutes
                + $ticket->mis_en_attente_le->diffInMinutes(now());
            $donnees['mis_en_attente_le'] = null;
        } elseif ($nouveauStatut === 'en_attente' && $ancienStatut !== 'en_attente') {
            $donnees['mis_en_attente_le'] = now();
        }

        if ($nouveauStatut === 'resolu' && $ticket->resolu_le === null) {
            $donnees['resolu_le'] = now();
        }

        if ($nouveauStatut === 'cloture' && $ticket->cloture_le === null) {
            $donnees['cloture_le'] = now();
        }

        $ticket->update($donnees);

        if ($assigneAId !== null && $assigneAId !== $ancienAssigne) {
            $this->notificationService->notifier(
                $ticket->assigneA,
                'ticket_assigne',
                "Ticket {$ticket->reference} assigné",
                $ticket->sujet,
            );
        }

        if ($nouveauStatut === 'resolu' && $ancienStatut !== 'resolu') {
            $this->notificationService->notifier(
                $ticket->demandeur,
                'ticket_resolu',
                "Ticket {$ticket->reference} résolu",
                $ticket->sujet,
            );
        }

        return $ticket;
    }

    public function cloturerAvecSatisfaction(Ticket $ticket, int $note): Ticket
    {
        $ticket->update(['satisfaction_note' => $note]);

        return $this->changerStatut($ticket, 'cloture');
    }

    private function prochaineReference(int $entrepriseId): string
    {
        $annee = now()->year;
        $compteur = Ticket::where('entreprise_id', $entrepriseId)
            ->whereYear('created_at', $annee)
            ->count() + 1;

        return sprintf('TCK-%d-%04d', $annee, $compteur);
    }
}
