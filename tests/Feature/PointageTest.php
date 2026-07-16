<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PointageTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_pointage_dans_le_perimetre_du_site_nest_pas_marque(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $token = $this->tokenPour($acteurs['employeUser']);

        // Le site de test est centré sur (5.320357, -4.016107) avec un rayon de 200m.
        $response = $this->postJson('/api/v1/presence/pointer', [
            'type' => 'entree',
            'source' => 'geolocalisation',
            'latitude' => 5.320400,
            'longitude' => -4.016200,
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertCreated()->assertJsonPath('data.hors_perimetre', false);
    }

    public function test_un_pointage_hors_du_perimetre_du_site_est_marque(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $token = $this->tokenPour($acteurs['employeUser']);

        $response = $this->postJson('/api/v1/presence/pointer', [
            'type' => 'entree',
            'source' => 'geolocalisation',
            'latitude' => 5.500000,
            'longitude' => -4.300000,
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertCreated()->assertJsonPath('data.hors_perimetre', true);
    }

    public function test_un_utilisateur_sans_dossier_employe_ne_peut_pas_pointer(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        // Le compte RH de test n'a pas de dossier Employe associé.
        $token = $this->tokenPour($acteurs['rhUser']);

        $response = $this->postJson('/api/v1/presence/pointer', [
            'type' => 'entree',
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertUnprocessable();
    }
}
