<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'matricule' => $this->matricule,
            'civilite' => $this->civilite,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'nom_complet' => $this->nomComplet(),
            'email' => $this->email,
            'telephone' => $this->telephone,
            'date_naissance' => $this->date_naissance,
            'adresse' => $this->adresse,
            'site' => new SiteResource($this->whenLoaded('site')),
            'departement' => new DepartementResource($this->whenLoaded('departement')),
            'poste' => new PosteResource($this->whenLoaded('poste')),
            'manager_id' => $this->manager_id,
            'date_embauche' => $this->date_embauche,
            'statut' => $this->statut,
            'solde_conge_jours' => $this->solde_conge_jours,
            'personnes_a_contacter' => $this->personnes_a_contacter,
            'contrat_actif' => new ContratResource($this->whenLoaded('contratActif', fn () => $this->contratActif->first())),
        ];
    }
}
