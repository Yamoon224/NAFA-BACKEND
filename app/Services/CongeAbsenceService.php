<?php

namespace App\Services;

use App\Models\CongeAbsence;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CongeAbsenceService
{
    public function soumettre(CongeAbsence $conge): CongeAbsence
    {
        $this->assertStatut($conge, ['brouillon']);

        $conge->update(['statut' => 'soumis']);

        return $conge;
    }

    public function validerManager(CongeAbsence $conge, User $manager): CongeAbsence
    {
        $this->assertStatut($conge, ['soumis']);

        $conge->update([
            'statut' => 'valide_manager',
            'valide_par_manager_id' => $manager->id,
            'valide_par_manager_at' => now(),
        ]);

        return $conge;
    }

    /**
     * Validation finale RH : c'est ici, et seulement ici, que le solde de
     * congés de l'employé est décrémenté (règle de gestion §5.3 du cahier).
     */
    public function validerRh(CongeAbsence $conge, User $rh): CongeAbsence
    {
        $this->assertStatut($conge, ['valide_manager']);

        return DB::transaction(function () use ($conge, $rh) {
            $conge->update([
                'statut' => 'valide_rh',
                'valide_par_rh_id' => $rh->id,
                'valide_par_rh_at' => now(),
            ]);

            $conge->employe->decrement('solde_conge_jours', (float) $conge->nombre_jours);

            return $conge;
        });
    }

    public function refuser(CongeAbsence $conge, string $motifRefus): CongeAbsence
    {
        $this->assertStatut($conge, ['soumis', 'valide_manager']);

        $conge->update([
            'statut' => 'refuse',
            'motif_refus' => $motifRefus,
        ]);

        return $conge;
    }

    private function assertStatut(CongeAbsence $conge, array $statutsAutorises): void
    {
        if (! in_array($conge->statut, $statutsAutorises, true)) {
            throw ValidationException::withMessages([
                'statut' => ["Transition impossible depuis le statut « {$conge->statut} »."],
            ]);
        }
    }
}
