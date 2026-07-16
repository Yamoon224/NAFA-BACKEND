<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FactureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'type' => $this->type,
            'client' => new ClientResource($this->whenLoaded('client')),
            'devis_id' => $this->devis_id,
            'facture_origine_id' => $this->facture_origine_id,
            'statut' => $this->statut,
            'date_facture' => $this->date_facture,
            'date_echeance' => $this->date_echeance,
            'montant_ht' => $this->montant_ht,
            'montant_tva' => $this->montant_tva,
            'montant_ttc' => $this->montant_ttc,
            'montant_paye' => $this->montant_paye,
            'lignes' => FactureLigneResource::collection($this->whenLoaded('lignes')),
            'paiements' => PaiementResource::collection($this->whenLoaded('paiements')),
        ];
    }
}
