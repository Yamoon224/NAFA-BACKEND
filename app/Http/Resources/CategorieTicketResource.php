<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategorieTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'delai_prise_en_charge_minutes' => $this->delai_prise_en_charge_minutes,
            'delai_resolution_minutes' => $this->delai_resolution_minutes,
        ];
    }
}
