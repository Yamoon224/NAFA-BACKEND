<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'actif' => $this->actif,
            'est_super_admin' => $this->est_super_admin,
            'client_id' => $this->client_id,
            'fournisseur_id' => $this->fournisseur_id,
            'notifications_email_actives' => $this->notifications_email_actives,
            'notifications_sms_actives' => $this->notifications_sms_actives,
            'entreprise' => new EntrepriseResource($this->whenLoaded('entreprise')),
            'employe_id' => $this->whenLoaded('employe', fn () => $this->employe?->id),
            'roles' => $this->whenLoaded('roles', fn () => $this->roles->pluck('name')),
            'permissions' => $this->when(
                $this->relationLoaded('roles'),
                fn () => $this->getAllPermissions()->pluck('name'),
            ),
        ];
    }
}
