<?php

namespace App\Services;

use App\Models\DemandeAchat;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class DemandeAchatService
{
    public function __construct(private readonly NotificationService $notificationService)
    {
    }

    public function valider(DemandeAchat $demande, User $validateur): DemandeAchat
    {
        $this->assertStatut($demande, ['soumise']);

        $demande->update([
            'statut' => 'validee',
            'valide_par_id' => $validateur->id,
            'valide_le' => now(),
        ]);

        $this->notificationService->notifier(
            $demande->demandeur,
            'demande_achat_validee',
            'Votre demande d\'achat est validée',
            null,
        );

        return $demande;
    }

    public function refuser(DemandeAchat $demande, string $motifRefus): DemandeAchat
    {
        $this->assertStatut($demande, ['soumise']);

        $demande->update([
            'statut' => 'refusee',
            'motif_refus' => $motifRefus,
        ]);

        $this->notificationService->notifier(
            $demande->demandeur,
            'demande_achat_refusee',
            'Votre demande d\'achat est refusée',
            $motifRefus,
        );

        return $demande;
    }

    private function assertStatut(DemandeAchat $demande, array $statutsAutorises): void
    {
        if (! in_array($demande->statut, $statutsAutorises, true)) {
            throw ValidationException::withMessages([
                'statut' => ["Transition impossible depuis le statut « {$demande->statut} »."],
            ]);
        }
    }
}
