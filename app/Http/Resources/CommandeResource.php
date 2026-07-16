<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommandeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'fournisseur' => new FournisseurResource($this->whenLoaded('fournisseur')),
            'demande_achat_id' => $this->demande_achat_id,
            'statut' => $this->statut,
            'date_commande' => $this->date_commande,
            'lignes' => CommandeLigneResource::collection($this->whenLoaded('lignes')),
            'montant_total' => $this->whenLoaded('lignes', fn () => $this->montantTotal()),
        ];
    }
}
