<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EcritureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'exercice_comptable_id' => $this->exercice_comptable_id,
            'journal' => new JournalResource($this->whenLoaded('journal')),
            'numero_piece' => $this->numero_piece,
            'date_ecriture' => $this->date_ecriture,
            'libelle' => $this->libelle,
            'source_type' => $this->source_type,
            'source_id' => $this->source_id,
            'lignes' => LigneEcritureResource::collection($this->whenLoaded('lignes')),
            'total_debit' => $this->whenLoaded('lignes', fn () => $this->totalDebit()),
            'total_credit' => $this->whenLoaded('lignes', fn () => $this->totalCredit()),
        ];
    }
}
