<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanningResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'regle_horaire' => new RegleHoraireResource($this->whenLoaded('regleHoraire')),
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'jours_travailles' => $this->jours_travailles,
        ];
    }
}
