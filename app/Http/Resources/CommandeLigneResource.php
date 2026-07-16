<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommandeLigneResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'article' => new ArticleResource($this->whenLoaded('article')),
            'quantite' => $this->quantite,
            'prix_unitaire' => $this->prix_unitaire,
            'quantite_recue' => $this->quantite_recue,
            'quantite_restante' => $this->quantiteRestante(),
        ];
    }
}
