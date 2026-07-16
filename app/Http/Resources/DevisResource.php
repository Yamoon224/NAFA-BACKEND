<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DevisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'client' => new ClientResource($this->whenLoaded('client')),
            'statut' => $this->statut,
            'date_devis' => $this->date_devis,
            'date_validite' => $this->date_validite,
            'remise_pourcent' => $this->remise_pourcent,
            'lignes' => DevisLigneResource::collection($this->whenLoaded('lignes')),
            'montant_ht' => $this->whenLoaded('lignes', fn () => $this->montantHt()),
        ];
    }
}
