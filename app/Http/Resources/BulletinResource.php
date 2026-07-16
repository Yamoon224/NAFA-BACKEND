<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BulletinResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'periode' => $this->periode,
            'salaire_brut' => $this->salaire_brut,
            'total_primes' => $this->total_primes,
            'total_retenues' => $this->total_retenues,
            'salaire_net' => $this->salaire_net,
            'url' => $this->chemin_fichier ? Storage::url($this->chemin_fichier) : null,
            'genere_le' => $this->genere_le,
        ];
    }
}
