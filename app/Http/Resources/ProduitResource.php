<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProduitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'nom' => $this->nom,
            'description' => $this->description,
            'unite' => $this->unite,
            'prix_unitaire' => $this->prix_unitaire,
            'taxe_id' => $this->taxe_id,
        ];
    }
}
