<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActiviteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'evenement' => $this->event,
            'description' => $this->description,
            'sujet_type' => $this->subject_type ? class_basename($this->subject_type) : null,
            'sujet_id' => $this->subject_id,
            'causeur' => $this->causer?->name,
            'proprietes' => $this->properties,
            'cree_le' => $this->created_at,
        ];
    }
}
