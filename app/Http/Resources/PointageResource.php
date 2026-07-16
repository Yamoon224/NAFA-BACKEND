<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PointageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employe_id' => $this->employe_id,
            'employe' => new EmployeResource($this->whenLoaded('employe')),
            'site_id' => $this->site_id,
            'type' => $this->type,
            'horodatage' => $this->horodatage,
            'source' => $this->source,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'hors_perimetre' => $this->hors_perimetre,
            'corrige_manuellement' => $this->corrige_manuellement,
            'justification' => $this->justification,
        ];
    }
}
