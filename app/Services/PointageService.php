<?php

namespace App\Services;

use App\Models\Employe;
use App\Models\Pointage;

class PointageService
{
    public function enregistrer(Employe $employe, array $data): Pointage
    {
        $site = $employe->site;
        $horsPerimetre = false;

        if ($site !== null && $site->latitude !== null && $site->longitude !== null
            && $site->rayon_metres !== null
            && isset($data['latitude'], $data['longitude'])) {
            $distance = $this->distanceMetres(
                (float) $site->latitude,
                (float) $site->longitude,
                (float) $data['latitude'],
                (float) $data['longitude'],
            );

            $horsPerimetre = $distance > $site->rayon_metres;
        }

        return Pointage::create([
            'employe_id' => $employe->id,
            'site_id' => $site?->id,
            'type' => $data['type'],
            'horodatage' => $data['horodatage'] ?? now(),
            'source' => $data['source'] ?? 'bouton',
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'hors_perimetre' => $horsPerimetre,
        ]);
    }

    public function distanceMetres(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $rayonTerre = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $rayonTerre * $c;
    }
}
