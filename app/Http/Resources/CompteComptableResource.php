<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompteComptableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'libelle' => $this->libelle,
            'type' => $this->type,
            'compte_parent_id' => $this->compte_parent_id,
        ];
    }
}
