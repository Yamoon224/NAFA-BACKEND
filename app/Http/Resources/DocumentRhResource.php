<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DocumentRhResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'type' => $this->type,
            'titre' => $this->titre,
            'url' => $this->chemin_fichier ? Storage::url($this->chemin_fichier) : null,
            'genere_le' => $this->genere_le,
        ];
    }
}
