<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DemandeAchatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'demandeur' => $this->whenLoaded('demandeur', fn () => ['id' => $this->demandeur->id, 'name' => $this->demandeur->name]),
            'statut' => $this->statut,
            'motif' => $this->motif,
            'motif_refus' => $this->motif_refus,
            'valide_le' => $this->valide_le,
            'lignes' => DemandeAchatLigneResource::collection($this->whenLoaded('lignes')),
            'created_at' => $this->created_at,
        ];
    }
}
