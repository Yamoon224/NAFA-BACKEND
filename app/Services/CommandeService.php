<?php

namespace App\Services;

use App\Models\Commande;
use App\Models\DemandeAchat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CommandeService
{
    /**
     * @param  array{article_id:int,quantite:float,prix_unitaire:float}[]  $lignes
     */
    public function creer(int $entrepriseId, int $fournisseurId, ?int $demandeAchatId, array $lignes): Commande
    {
        if ($demandeAchatId !== null) {
            $demande = DemandeAchat::findOrFail($demandeAchatId);

            // Règle de gestion (§5.6) : un bon de commande n'est émis qu'après
            // validation de la demande d'achat à laquelle il est rattaché.
            if ($demande->statut !== 'validee') {
                throw ValidationException::withMessages([
                    'demande_achat_id' => ["La demande d'achat doit être validée avant l'émission d'un bon de commande."],
                ]);
            }
        }

        return DB::transaction(function () use ($entrepriseId, $fournisseurId, $demandeAchatId, $lignes) {
            $commande = Commande::create([
                'entreprise_id' => $entrepriseId,
                'fournisseur_id' => $fournisseurId,
                'demande_achat_id' => $demandeAchatId,
                'numero' => $this->prochainNumero($entrepriseId),
                'statut' => 'envoyee',
                'date_commande' => now(),
            ]);

            foreach ($lignes as $ligne) {
                $commande->lignes()->create($ligne);
            }

            return $commande->load('lignes');
        });
    }

    private function prochainNumero(int $entrepriseId): string
    {
        $annee = now()->year;
        $compteur = Commande::where('entreprise_id', $entrepriseId)
            ->whereYear('created_at', $annee)
            ->count() + 1;

        return sprintf('BC-%d-%04d', $annee, $compteur);
    }
}
