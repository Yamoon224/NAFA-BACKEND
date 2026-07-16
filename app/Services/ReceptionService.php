<?php

namespace App\Services;

use App\Models\Commande;
use App\Models\CommandeLigne;
use App\Models\MouvementStock;
use App\Models\Reception;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReceptionService
{
    /**
     * Enregistre une réception (partielle ou totale) et met à jour le stock.
     *
     * Règle de gestion (§5.6) : le stock est mis à jour automatiquement à la
     * réception validée.
     *
     * @param  array{commande_ligne_id:int,quantite_recue:float,conforme?:bool}[]  $lignes
     */
    public function enregistrer(Commande $commande, array $lignes, User $recuPar): Reception
    {
        return DB::transaction(function () use ($commande, $lignes, $recuPar) {
            $reception = Reception::create([
                'entreprise_id' => $commande->entreprise_id,
                'commande_id' => $commande->id,
                'date_reception' => now(),
                'statut' => 'partielle',
                'recu_par_id' => $recuPar->id,
            ]);

            foreach ($lignes as $ligne) {
                $commandeLigne = CommandeLigne::where('id', $ligne['commande_ligne_id'])
                    ->where('commande_id', $commande->id)
                    ->firstOrFail();

                $quantiteRecue = (float) $ligne['quantite_recue'];

                if ($quantiteRecue > $commandeLigne->quantiteRestante() + 0.001) {
                    throw ValidationException::withMessages([
                        'lignes' => ["La quantité reçue dépasse la quantité restant à livrer pour l'article {$commandeLigne->article->nom}."],
                    ]);
                }

                $reception->lignes()->create([
                    'commande_ligne_id' => $commandeLigne->id,
                    'quantite_recue' => $quantiteRecue,
                    'conforme' => $ligne['conforme'] ?? true,
                ]);

                $commandeLigne->increment('quantite_recue', $quantiteRecue);

                $commandeLigne->article->increment('stock_actuel', $quantiteRecue);

                MouvementStock::create([
                    'entreprise_id' => $commande->entreprise_id,
                    'article_id' => $commandeLigne->article_id,
                    'type' => 'entree',
                    'quantite' => $quantiteRecue,
                    'motif' => "Réception commande {$commande->numero}",
                    'reference_type' => Reception::class,
                    'reference_id' => $reception->id,
                ]);
            }

            $commande->refresh();
            $totalementRecue = $commande->lignes->every(fn (CommandeLigne $l) => $l->quantiteRestante() <= 0.001);

            $reception->update(['statut' => $totalementRecue ? 'totale' : 'partielle']);
            $commande->update(['statut' => $totalementRecue ? 'recue' : 'partiellement_recue']);

            return $reception->load('lignes.commandeLigne.article');
        });
    }
}
