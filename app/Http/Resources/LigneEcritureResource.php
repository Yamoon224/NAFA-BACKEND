<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LigneEcritureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'compte_comptable_id' => $this->compte_comptable_id,
            'compte_numero' => $this->whenLoaded('compteComptable', fn () => $this->compteComptable->numero),
            'libelle' => $this->libelle,
            'debit' => $this->debit,
            'credit' => $this->credit,
        ];
    }
}
