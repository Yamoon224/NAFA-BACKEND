<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContratResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'type' => $this->type,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'salaire_base' => $this->salaire_base,
            'periode_essai_fin' => $this->periode_essai_fin,
            'statut' => $this->statut,
            'notes' => $this->notes,
        ];
    }
}
