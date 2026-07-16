<?php

namespace App\Services;

use App\Models\Devis;
use App\Models\Facture;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DevisService
{
    /**
     * @param  array{produit_id?:int,libelle:string,quantite:float,prix_unitaire:float,taux_tva?:float}[]  $lignes
     */
    public function creer(int $entrepriseId, array $data, array $lignes): Devis
    {
        return DB::transaction(function () use ($entrepriseId, $data, $lignes) {
            $devis = Devis::create([
                'entreprise_id' => $entrepriseId,
                'client_id' => $data['client_id'],
                'numero' => $this->prochainNumero($entrepriseId),
                'statut' => 'brouillon',
                'date_devis' => $data['date_devis'] ?? now(),
                'date_validite' => $data['date_validite'] ?? null,
                'remise_pourcent' => $data['remise_pourcent'] ?? 0,
            ]);

            foreach ($lignes as $ligne) {
                $devis->lignes()->create($ligne);
            }

            return $devis->load('lignes');
        });
    }

    public function accepter(Devis $devis): Devis
    {
        $this->assertStatut($devis, ['brouillon', 'envoye']);
        $devis->update(['statut' => 'accepte']);

        return $devis;
    }

    public function refuser(Devis $devis): Devis
    {
        $this->assertStatut($devis, ['brouillon', 'envoye']);
        $devis->update(['statut' => 'refuse']);

        return $devis;
    }

    /**
     * Conversion devis → commande → facture (cahier §5.7) : crée une facture
     * brouillon reprenant les lignes du devis accepté.
     */
    public function convertirEnFacture(Devis $devis): Facture
    {
        if ($devis->statut !== 'accepte') {
            throw ValidationException::withMessages([
                'statut' => ['Seul un devis accepté peut être converti en facture.'],
            ]);
        }

        return DB::transaction(function () use ($devis) {
            $facture = Facture::create([
                'entreprise_id' => $devis->entreprise_id,
                'client_id' => $devis->client_id,
                'devis_id' => $devis->id,
                'type' => 'standard',
                'statut' => 'brouillon',
                'date_facture' => now(),
            ]);

            foreach ($devis->lignes as $ligne) {
                $facture->lignes()->create([
                    'produit_id' => $ligne->produit_id,
                    'libelle' => $ligne->libelle,
                    'quantite' => $ligne->quantite,
                    'prix_unitaire' => $ligne->prix_unitaire,
                    'taux_tva' => $ligne->taux_tva,
                ]);
            }

            return $facture->load('lignes');
        });
    }

    private function prochainNumero(int $entrepriseId): string
    {
        $annee = now()->year;
        $compteur = Devis::where('entreprise_id', $entrepriseId)
            ->whereYear('created_at', $annee)
            ->count() + 1;

        return sprintf('DEV-%d-%04d', $annee, $compteur);
    }

    private function assertStatut(Devis $devis, array $statutsAutorises): void
    {
        if (! in_array($devis->statut, $statutsAutorises, true)) {
            throw ValidationException::withMessages([
                'statut' => ["Transition impossible depuis le statut « {$devis->statut} »."],
            ]);
        }
    }
}
