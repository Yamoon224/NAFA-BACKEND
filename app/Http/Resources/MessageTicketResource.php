<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'auteur' => $this->whenLoaded('auteur', fn () => $this->auteur ? ['id' => $this->auteur->id, 'name' => $this->auteur->name] : null),
            'contenu' => $this->contenu,
            'interne' => $this->interne,
            'created_at' => $this->created_at,
        ];
    }
}
