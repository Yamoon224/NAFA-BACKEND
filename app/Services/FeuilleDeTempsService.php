<?php

namespace App\Services;

use App\Models\Employe;
use App\Models\FeuilleDeTemps;
use Carbon\CarbonImmutable;

class FeuilleDeTempsService
{
    public function genererPourPeriode(Employe $employe, string $periode): FeuilleDeTemps
    {
        $debut = CarbonImmutable::createFromFormat('Y-m', $periode)->startOfMonth();
        $fin = $debut->endOfMonth();

        $pointages = $employe->pointages()
            ->whereBetween('horodatage', [$debut, $fin])
            ->orderBy('horodatage')
            ->get();

        $regleHoraire = $employe->plannings()
            ->whereDate('date_debut', '<=', $fin)
            ->where(fn ($q) => $q->whereNull('date_fin')->orWhereDate('date_fin', '>=', $debut))
            ->with('regleHoraire')
            ->latest('date_debut')
            ->first()?->regleHoraire;

        $heuresTravaillees = 0.0;
        $heuresRetard = 0.0;
        $entreeEnCours = null;

        foreach ($pointages as $pointage) {
            if ($pointage->type === 'entree') {
                $entreeEnCours = $pointage;

                if ($regleHoraire?->heure_debut) {
                    $heureAttendue = $pointage->horodatage->copy()->setTimeFromTimeString($regleHoraire->heure_debut);
                    if ($pointage->horodatage->gt($heureAttendue)) {
                        $heuresRetard += $heureAttendue->diffInMinutes($pointage->horodatage) / 60;
                    }
                }
            } elseif ($pointage->type === 'sortie' && $entreeEnCours !== null) {
                $heuresTravaillees += $entreeEnCours->horodatage->diffInMinutes($pointage->horodatage) / 60;
                $entreeEnCours = null;
            }
        }

        $seuilHeuresSup = $regleHoraire?->seuil_heures_sup ?? (($regleHoraire?->heures_hebdo ?? 40) * 4);
        $heuresSupplementaires = max(0, $heuresTravaillees - $seuilHeuresSup);

        return FeuilleDeTemps::updateOrCreate(
            ['employe_id' => $employe->id, 'periode' => $periode],
            [
                'heures_travaillees' => round($heuresTravaillees, 2),
                'heures_retard' => round($heuresRetard, 2),
                'heures_supplementaires' => round($heuresSupplementaires, 2),
                'statut' => 'brouillon',
            ]
        );
    }
}
