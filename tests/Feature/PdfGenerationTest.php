<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Employe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PdfGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_pdf_dune_facture_validee_est_telechargeable(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);

        $facture = $this->postJson('/api/v1/ventes/factures', [
            'client_id' => $client->id,
            'lignes' => [['libelle' => 'Prestation', 'quantite' => 1, 'prix_unitaire' => 1000, 'taux_tva' => 0]],
        ]);
        $factureId = $facture->json('data.id');
        $this->postJson("/api/v1/ventes/factures/{$factureId}/valider")->assertOk();

        $response = $this->get("/api/v1/ventes/factures/{$factureId}/pdf");

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_le_pdf_dun_bulletin_est_telechargeable_par_lemploye_concerne(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $employe = $acteurs['employe'];

        Sanctum::actingAs($acteurs['rhUser']);
        $bulletin = $this->postJson('/api/v1/rh/bulletins/generer', [
            'employe_id' => $employe->id,
            'periode' => now()->format('Y-m'),
        ]);
        $bulletinId = $bulletin->json('data.id');

        Sanctum::actingAs($acteurs['employeUser']);
        $response = $this->get("/api/v1/rh/bulletins/{$bulletinId}/pdf");

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_un_employe_ne_peut_pas_telecharger_le_bulletin_dun_collegue(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        Sanctum::actingAs($acteurs['rhUser']);
        $bulletin = $this->postJson('/api/v1/rh/bulletins/generer', [
            'employe_id' => $acteurs['managerEmploye']->id,
            'periode' => now()->format('Y-m'),
        ]);
        $bulletinId = $bulletin->json('data.id');

        Sanctum::actingAs($acteurs['employeUser']);
        $response = $this->get("/api/v1/rh/bulletins/{$bulletinId}/pdf");

        $response->assertForbidden();
    }

    public function test_le_pdf_dune_facture_dune_autre_entreprise_est_introuvable(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $clientA = Client::create(['entreprise_id' => $a['entreprise']->id, 'nom' => 'Client A', 'statut' => 'actif']);

        Sanctum::actingAs($a['commercialUser']);
        $facture = $this->postJson('/api/v1/ventes/factures', [
            'client_id' => $clientA->id,
            'lignes' => [['libelle' => 'Prestation', 'quantite' => 1, 'prix_unitaire' => 1000, 'taux_tva' => 0]],
        ]);
        $factureId = $facture->json('data.id');
        $this->postJson("/api/v1/ventes/factures/{$factureId}/valider")->assertOk();

        Sanctum::actingAs($b['commercialUser']);
        $response = $this->get("/api/v1/ventes/factures/{$factureId}/pdf");

        $response->assertNotFound();
    }

    public function test_le_pdf_dun_bulletin_dune_autre_entreprise_est_introuvable(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        Sanctum::actingAs($a['rhUser']);
        $bulletin = $this->postJson('/api/v1/rh/bulletins/generer', [
            'employe_id' => $a['employe']->id,
            'periode' => now()->format('Y-m'),
        ]);
        $bulletinId = $bulletin->json('data.id');

        Sanctum::actingAs($b['rhUser']);
        $response = $this->get("/api/v1/rh/bulletins/{$bulletinId}/pdf");

        $response->assertNotFound();
    }

    public function test_le_pdf_dun_devis_est_telechargeable(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);
        $devis = $this->postJson('/api/v1/ventes/devis', [
            'client_id' => $client->id,
            'lignes' => [['libelle' => 'Prestation', 'quantite' => 1, 'prix_unitaire' => 1000, 'taux_tva' => 0]],
        ]);
        $devisId = $devis->json('data.id');

        $response = $this->get("/api/v1/ventes/devis/{$devisId}/pdf");

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_le_pdf_dun_devis_dune_autre_entreprise_est_introuvable(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $clientA = Client::create(['entreprise_id' => $a['entreprise']->id, 'nom' => 'Client A', 'statut' => 'actif']);

        Sanctum::actingAs($a['commercialUser']);
        $devis = $this->postJson('/api/v1/ventes/devis', [
            'client_id' => $clientA->id,
            'lignes' => [['libelle' => 'Prestation', 'quantite' => 1, 'prix_unitaire' => 1000, 'taux_tva' => 0]],
        ]);
        $devisId = $devis->json('data.id');

        Sanctum::actingAs($b['commercialUser']);
        $response = $this->get("/api/v1/ventes/devis/{$devisId}/pdf");

        $response->assertNotFound();
    }
}
