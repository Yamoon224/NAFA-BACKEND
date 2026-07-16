<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DemandeAchatLigneResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'article' => new ArticleResource($this->whenLoaded('article')),
            'quantite' => $this->quantite,
            'commentaire' => $this->commentaire,
        ];
    }
}
