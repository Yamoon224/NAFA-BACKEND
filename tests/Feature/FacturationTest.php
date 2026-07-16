<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FacturationTest extends TestCase
{
    use RefreshDatabase;

    private function creerFactureBrouillon(array $acteurs, Client $client, float $montant = 1000): \Illuminate\Testing\TestResponse
    {
        Sanctum::actingAs($acteurs['commercialUser']);

        return $this->postJson('/api/v1/ventes/factures', [
            'client_id' => $client->id,
            'lignes' => [['libelle' => 'Prestation', 'quantite' => 1, 'prix_unitaire' => $montant, 'taux_tva' => 0]],
        ]);
    }

    public function test_une_facture_validee_nest_plus_modifiable(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);
        $facture = $this->creerFactureBrouillon($acteurs, $client);
        $factureId = $facture->json('data.id');

        Sanctum::actingAs($acteurs['commercialUser']);
        $this->postJson("/api/v1/ventes/factures/{$factureId}/valider")->assertOk();

        $response = $this->putJson("/api/v1/ventes/factures/{$factureId}", [
            'client_id' => $client->id,
            'lignes' => [['libelle' => 'Modifiée', 'quantite' => 1, 'prix_unitaire' => 2000, 'taux_tva' => 0]],
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('statut');
    }

    public function test_un_avoir_corrige_une_facture_validee(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);
        $facture = $this->creerFactureBrouillon($acteurs, $client, 1000);
        $factureId = $facture->json('data.id');
        $this->postJson("/api/v1/ventes/factures/{$factureId}/valider")->assertOk();

        $avoir = $this->postJson("/api/v1/ventes/factures/{$factureId}/avoir", ['motif' => 'Erreur de facturation']);

        $avoir->assertOk();
        $this->assertSame('avoir', $avoir->json('data.type'));
        $this->assertSame($factureId, $avoir->json('data.facture_origine_id'));
        $this->assertLessThan(0, $avoir->json('data.montant_ht'));
    }

    public function test_le_statut_de_la_facture_evolue_selon_les_paiements(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);
        $facture = $this->creerFactureBrouillon($acteurs, $client, 1000);
        $factureId = $facture->json('data.id');
        $this->postJson("/api/v1/ventes/factures/{$factureId}/valider")->assertOk();

        $paiementPartiel = $this->postJson("/api/v1/ventes/factures/{$factureId}/paiements", [
            'montant' => 400,
            'mode_paiement' => 'virement',
        ]);
        $paiementPartiel->assertCreated();

        $apresPartiel = $this->getJson("/api/v1/ventes/factures/{$factureId}");
        $apresPartiel->assertJsonPath('data.statut', 'partiellement_payee');

        $this->postJson("/api/v1/ventes/factures/{$factureId}/paiements", [
            'montant' => 600,
            'mode_paiement' => 'virement',
        ])->assertCreated();

        $apresSolde = $this->getJson("/api/v1/ventes/factures/{$factureId}");
        $apresSolde->assertJsonPath('data.statut', 'payee');
    }

    public function test_la_numerotation_des_factures_est_sequentielle(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);

        $facture1 = $this->creerFactureBrouillon($acteurs, $client, 1000);
        $this->postJson("/api/v1/ventes/factures/{$facture1->json('data.id')}/valider");

        $facture2 = $this->creerFactureBrouillon($acteurs, $client, 2000);
        $reponse2 = $this->postJson("/api/v1/ventes/factures/{$facture2->json('data.id')}/valider");

        $annee = now()->year;
        $this->assertSame("FAC-{$annee}-0001", $this->getJson("/api/v1/ventes/factures/{$facture1->json('data.id')}")->json('data.numero'));
        $this->assertSame("FAC-{$annee}-0002", $reponse2->json('data.numero'));
    }
}
