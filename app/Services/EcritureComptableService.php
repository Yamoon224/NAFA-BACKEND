<?php

namespace App\Services;

use App\Models\Ecriture;
use App\Models\ExerciceComptable;
use App\Models\Facture;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EcritureComptableService
{
    /**
     * Crée une écriture avec ses lignes.
     *
     * Règles de gestion (§5.5 du cahier) :
     * - une écriture doit être équilibrée (total débit = total crédit) ;
     * - une période comptable clôturée n'accepte plus de nouvelle écriture.
     *
     * @param  array{compte_comptable_id:int,libelle?:string,debit?:float,credit?:float}[]  $lignes
     */
    public function creer(array $data, array $lignes): Ecriture
    {
        $exercice = ExerciceComptable::findOrFail($data['exercice_comptable_id']);

        if ($exercice->estCloture()) {
            throw ValidationException::withMessages([
                'exercice_comptable_id' => ["L'exercice « {$exercice->libelle} » est clôturé et n'accepte plus d'écriture."],
            ]);
        }

        $totalDebit = round((float) collect($lignes)->sum('debit'), 2);
        $totalCredit = round((float) collect($lignes)->sum('credit'), 2);

        if ($totalDebit !== $totalCredit || $totalDebit === 0.0) {
            throw ValidationException::withMessages([
                'lignes' => ["L'écriture n'est pas équilibrée (débit {$totalDebit} ≠ crédit {$totalCredit})."],
            ]);
        }

        return DB::transaction(function () use ($data, $lignes) {
            $ecriture = Ecriture::create($data);
            foreach ($lignes as $ligne) {
                $ecriture->lignes()->create($ligne);
            }

            return $ecriture->load('lignes');
        });
    }

    /**
     * Génère automatiquement l'écriture comptable d'une facture validée
     * (règle de gestion §5.5 : toute facture validée génère l'écriture correspondante).
     */
    public function genererDepuisFacture(Facture $facture): ?Ecriture
    {
        $entrepriseId = $facture->entreprise_id;

        $exercice = ExerciceComptable::where('entreprise_id', $entrepriseId)
            ->where('statut', 'ouvert')
            ->where('date_debut', '<=', $facture->date_facture)
            ->where('date_fin', '>=', $facture->date_facture)
            ->first();

        $journalVentes = \App\Models\Journal::where('entreprise_id', $entrepriseId)
            ->where('type', 'ventes')
            ->first();

        $compteClient = \App\Models\CompteComptable::where('entreprise_id', $entrepriseId)
            ->where('numero', '411000')
            ->first();

        $compteVentes = \App\Models\CompteComptable::where('entreprise_id', $entrepriseId)
            ->where('numero', '706000')
            ->first();

        $compteTva = \App\Models\CompteComptable::where('entreprise_id', $entrepriseId)
            ->where('numero', '445710')
            ->first();

        if ($exercice === null || $journalVentes === null || $compteClient === null || $compteVentes === null) {
            return null;
        }

        $lignes = [
            [
                'compte_comptable_id' => $compteClient->id,
                'libelle' => "Facture {$facture->numero}",
                'debit' => $facture->montant_ttc,
                'credit' => 0,
            ],
            [
                'compte_comptable_id' => $compteVentes->id,
                'libelle' => "Facture {$facture->numero}",
                'debit' => 0,
                'credit' => $facture->montant_ht,
            ],
        ];

        if ($facture->montant_tva > 0 && $compteTva !== null) {
            $lignes[] = [
                'compte_comptable_id' => $compteTva->id,
                'libelle' => "TVA facture {$facture->numero}",
                'debit' => 0,
                'credit' => $facture->montant_tva,
            ];
        } elseif ($facture->montant_tva > 0) {
            // Pas de compte de TVA paramétré : on rattache la TVA aux ventes pour rester équilibré.
            $lignes[1]['credit'] += $facture->montant_tva;
        }

        return $this->creer([
            'entreprise_id' => $entrepriseId,
            'exercice_comptable_id' => $exercice->id,
            'journal_id' => $journalVentes->id,
            'numero_piece' => $facture->numero,
            'date_ecriture' => $facture->date_facture,
            'libelle' => "Facture {$facture->numero}",
            'source_type' => Facture::class,
            'source_id' => $facture->id,
        ], $lignes);
    }
}
