<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FactureLigneResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'produit_id' => $this->produit_id,
            'libelle' => $this->libelle,
            'quantite' => $this->quantite,
            'prix_unitaire' => $this->prix_unitaire,
            'taux_tva' => $this->taux_tva,
        ];
    }
}
