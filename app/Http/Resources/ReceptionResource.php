<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'commande_id' => $this->commande_id,
            'date_reception' => $this->date_reception,
            'statut' => $this->statut,
            'lignes' => $this->whenLoaded('lignes', fn () => $this->lignes->map(fn ($l) => [
                'id' => $l->id,
                'article' => $l->commandeLigne->article->nom,
                'quantite_recue' => $l->quantite_recue,
                'conforme' => $l->conforme,
            ])),
        ];
    }
}
