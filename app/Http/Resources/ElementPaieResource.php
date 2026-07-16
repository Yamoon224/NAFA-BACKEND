<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ElementPaieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'type' => $this->type,
            'libelle' => $this->libelle,
            'montant' => $this->montant,
            'periode' => $this->periode,
        ];
    }
}
