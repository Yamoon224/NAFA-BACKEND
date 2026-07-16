<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegleHoraireResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'heures_hebdo' => $this->heures_hebdo,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
            'seuil_heures_sup' => $this->seuil_heures_sup,
        ];
    }
}
