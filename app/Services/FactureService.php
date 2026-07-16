<?php

namespace App\Services;

use App\Models\Facture;
use App\Models\Paiement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FactureService
{
    public function __construct(private readonly EcritureComptableService $ecritureComptableService)
    {
    }

    /**
     * @param  array{produit_id?:int,libelle:string,quantite:float,prix_unitaire:float,taux_tva?:float}[]  $lignes
     */
    public function creer(int $entrepriseId, array $data, array $lignes): Facture
    {
        return DB::transaction(function () use ($entrepriseId, $data, $lignes) {
            $facture = Facture::create([
                'entreprise_id' => $entrepriseId,
                'client_id' => $data['client_id'],
                'devis_id' => $data['devis_id'] ?? null,
                'type' => $data['type'] ?? 'standard',
                'statut' => 'brouillon',
                'date_facture' => $data['date_facture'] ?? now(),
                'date_echeance' => $data['date_echeance'] ?? null,
            ]);

            foreach ($lignes as $ligne) {
                $facture->lignes()->create($ligne);
            }

            $this->recalculerMontants($facture);

            return $facture->fresh('lignes');
        });
    }

    public function modifier(Facture $facture, array $data, ?array $lignes): Facture
    {
        // Règle de gestion (§5.7) : une facture validée n'est plus modifiable ;
        // toute correction passe par un avoir.
        if (! $facture->estModifiable()) {
            throw ValidationException::withMessages([
                'statut' => ['Cette facture est validée et ne peut plus être modifiée. Émettez un avoir pour la corriger.'],
            ]);
        }

        return DB::transaction(function () use ($facture, $data, $lignes) {
            $facture->update($data);

            if ($lignes !== null) {
                $facture->lignes()->delete();
                foreach ($lignes as $ligne) {
                    $facture->lignes()->create($ligne);
                }
            }

            $this->recalculerMontants($facture);

            return $facture->fresh('lignes');
        });
    }

    /**
     * Valide la facture : lui attribue son numéro séquentiel définitif,
     * fige ses montants et déclenche la génération de l'écriture comptable
     * (règles de gestion §5.5 et §5.7).
     */
    public function valider(Facture $facture): Facture
    {
        if ($facture->statut !== 'brouillon') {
            throw ValidationException::withMessages([
                'statut' => ["Seule une facture en brouillon peut être validée."],
            ]);
        }

        return DB::transaction(function () use ($facture) {
            $facture->update([
                'numero' => $this->prochainNumero($facture->entreprise_id),
                'statut' => 'validee',
            ]);

            $this->ecritureComptableService->genererDepuisFacture($facture);

            return $facture->fresh('lignes');
        });
    }

    /**
     * Émet un avoir (facture négative) qui référence la facture d'origine,
     * seul moyen de corriger une facture déjà validée (§5.7).
     */
    public function emettreAvoir(Facture $factureOrigine, ?string $motif = null): Facture
    {
        if ($factureOrigine->statut === 'brouillon') {
            throw ValidationException::withMessages([
                'statut' => ['Un avoir ne peut être émis que sur une facture validée.'],
            ]);
        }

        return DB::transaction(function () use ($factureOrigine, $motif) {
            $avoir = Facture::create([
                'entreprise_id' => $factureOrigine->entreprise_id,
                'client_id' => $factureOrigine->client_id,
                'facture_origine_id' => $factureOrigine->id,
                'type' => 'avoir',
                'statut' => 'brouillon',
                'date_facture' => now(),
            ]);

            foreach ($factureOrigine->lignes as $ligne) {
                $avoir->lignes()->create([
                    'produit_id' => $ligne->produit_id,
                    'libelle' => $motif ?? "Avoir sur facture {$factureOrigine->numero} — {$ligne->libelle}",
                    'quantite' => -1 * (float) $ligne->quantite,
                    'prix_unitaire' => $ligne->prix_unitaire,
                    'taux_tva' => $ligne->taux_tva,
                ]);
            }

            $this->recalculerMontants($avoir);

            return $this->valider($avoir->fresh('lignes'));
        });
    }

    /**
     * Enregistre un encaissement et fait évoluer automatiquement le statut
     * de la facture selon le cumul des paiements (§5.7).
     */
    public function enregistrerPaiement(Facture $facture, array $data): Paiement
    {
        if ($facture->statut === 'brouillon') {
            throw ValidationException::withMessages([
                'statut' => ['Impossible d\'encaisser une facture non validée.'],
            ]);
        }

        return DB::transaction(function () use ($facture, $data) {
            $paiement = $facture->paiements()->create([
                'entreprise_id' => $facture->entreprise_id,
                ...$data,
            ]);

            $totalPaye = round((float) $facture->paiements()->sum('montant'), 2);
            $statut = match (true) {
                $totalPaye >= (float) $facture->montant_ttc => 'payee',
                $totalPaye > 0 => 'partiellement_payee',
                default => $facture->statut,
            };

            $facture->update(['montant_paye' => $totalPaye, 'statut' => $statut]);

            return $paiement;
        });
    }

    private function recalculerMontants(Facture $facture): void
    {
        $lignes = $facture->lignes()->get();

        $montantHt = round((float) $lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire), 2);
        $montantTva = round((float) $lignes->sum(fn ($l) => $l->quantite * $l->prix_unitaire * $l->taux_tva / 100), 2);

        $facture->update([
            'montant_ht' => $montantHt,
            'montant_tva' => $montantTva,
            'montant_ttc' => $montantHt + $montantTva,
        ]);
    }

    private function prochainNumero(int $entrepriseId): string
    {
        // Numérotation séquentielle et continue (§5.7) : basée sur le nombre de
        // factures déjà numérotées (validées), jamais sur les brouillons.
        $annee = now()->year;
        $compteur = Facture::where('entreprise_id', $entrepriseId)
            ->whereNotNull('numero')
            ->whereYear('date_facture', $annee)
            ->count() + 1;

        return sprintf('FAC-%d-%04d', $annee, $compteur);
    }
}
