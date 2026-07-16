<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'categorie' => new CategorieTicketResource($this->whenLoaded('categorie')),
            'demandeur' => $this->whenLoaded('demandeur', fn () => ['id' => $this->demandeur->id, 'name' => $this->demandeur->name]),
            'assigne_a' => $this->whenLoaded('assigneA', fn () => $this->assigneA ? ['id' => $this->assigneA->id, 'name' => $this->assigneA->name] : null),
            'sujet' => $this->sujet,
            'description' => $this->description,
            'priorite' => $this->priorite,
            'statut' => $this->statut,
            'origine' => $this->origine,
            'ouvert_le' => $this->ouvert_le,
            'premiere_prise_en_charge_le' => $this->premiere_prise_en_charge_le,
            'resolu_le' => $this->resolu_le,
            'cloture_le' => $this->cloture_le,
            'satisfaction_note' => $this->satisfaction_note,
            'en_retard' => $this->estEnRetard(),
            'messages' => MessageTicketResource::collection($this->whenLoaded('messages')),
        ];
    }
}
