<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CongeAbsenceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'employe' => new EmployeResource($this->whenLoaded('employe')),
            'type' => $this->type,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'nombre_jours' => $this->nombre_jours,
            'motif' => $this->motif,
            'statut' => $this->statut,
            'valide_par_manager_id' => $this->valide_par_manager_id,
            'valide_par_manager_at' => $this->valide_par_manager_at,
            'valide_par_rh_id' => $this->valide_par_rh_id,
            'valide_par_rh_at' => $this->valide_par_rh_at,
            'motif_refus' => $this->motif_refus,
            'created_at' => $this->created_at,
        ];
    }
}
