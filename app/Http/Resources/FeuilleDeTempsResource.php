<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeuilleDeTempsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'employe' => new EmployeResource($this->whenLoaded('employe')),
            'periode' => $this->periode,
            'heures_travaillees' => $this->heures_travaillees,
            'heures_retard' => $this->heures_retard,
            'heures_supplementaires' => $this->heures_supplementaires,
            'heures_absence' => $this->heures_absence,
            'statut' => $this->statut,
            'valide_par_id' => $this->valide_par_id,
            'valide_le' => $this->valide_le,
        ];
    }
}
