<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EntrepriseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'raison_sociale' => $this->raison_sociale,
            'identifiant_legal' => $this->identifiant_legal,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'adresse' => $this->adresse,
            'devise' => $this->devise,
            'langue' => $this->langue,
            'fuseau_horaire' => $this->fuseau_horaire,
            'statut' => $this->statut,
            'modules_actifs' => $this->modules_actifs,
            'limite_employes' => $this->limite_employes,
            'created_at' => $this->created_at,
        ];
    }
}
