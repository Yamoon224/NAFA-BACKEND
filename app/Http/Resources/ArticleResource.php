<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'nom' => $this->nom,
            'description' => $this->description,
            'unite' => $this->unite,
            'prix_achat' => $this->prix_achat,
            'stock_actuel' => $this->stock_actuel,
            'seuil_reapprovisionnement' => $this->seuil_reapprovisionnement,
            'sous_le_seuil' => $this->sousLeSeuil(),
        ];
    }
}
