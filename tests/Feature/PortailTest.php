<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Fournisseur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PortailTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_ne_voit_que_ses_propres_factures(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $clientA = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client A', 'statut' => 'actif']);
        $clientB = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client B', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);
        $accesPortail = $this->postJson("/api/v1/ventes/clients/{$clientA->id}/portail-acces", [
            'email' => 'client-a@test.local',
            'password' => 'password123',
        ]);
        $accesPortail->assertCreated();
        $portailUserId = $accesPortail->json('data.id');

        $factureA = $this->postJson('/api/v1/ventes/factures', [
            'client_id' => $clientA->id,
            'lignes' => [['libelle' => 'Prestation A', 'quantite' => 1, 'prix_unitaire' => 1000, 'taux_tva' => 0]],
        ]);
        $this->postJson("/api/v1/ventes/factures/{$factureA->json('data.id')}/valider")->assertOk();

        $factureB = $this->postJson('/api/v1/ventes/factures', [
            'client_id' => $clientB->id,
            'lignes' => [['libelle' => 'Prestation B', 'quantite' => 1, 'prix_unitaire' => 2000, 'taux_tva' => 0]],
        ]);
        $this->postJson("/api/v1/ventes/factures/{$factureB->json('data.id')}/valider")->assertOk();

        $portailUser = \App\Models\User::find($portailUserId);
        Sanctum::actingAs($portailUser);

        $liste = $this->getJson('/api/v1/portail/factures');
        $liste->assertOk();
        $this->assertCount(1, $liste->json('data'));
        $this->assertSame('Client A', $liste->json('data.0.client.nom'));

        $this->getJson("/api/v1/portail/factures/{$factureB->json('data.id')}")->assertNotFound();
    }

    public function test_un_utilisateur_portail_ne_peut_pas_acceder_aux_routes_internes(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $client = Client::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Client Test', 'statut' => 'actif']);

        Sanctum::actingAs($acteurs['commercialUser']);
        $acces = $this->postJson("/api/v1/ventes/clients/{$client->id}/portail-acces", [
            'email' => 'client-test@test.local',
            'password' => 'password123',
        ]);

        $portailUser = \App\Models\User::find($acces->json('data.id'));
        Sanctum::actingAs($portailUser);

        $this->getJson('/api/v1/rh/employes')->assertForbidden();
        $this->getJson('/api/v1/sites')->assertForbidden();
        $this->getJson('/api/v1/auth/me')->assertOk();
    }

    public function test_un_fournisseur_ne_voit_que_ses_propres_commandes(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $fournisseurA = Fournisseur::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Fournisseur A', 'statut' => 'actif']);
        $fournisseurB = Fournisseur::create(['entreprise_id' => $acteurs['entreprise']->id, 'nom' => 'Fournisseur B', 'statut' => 'actif']);
        $article = \App\Models\Article::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'reference' => 'ART-PORTAIL',
            'nom' => 'Article Test',
            'stock_actuel' => 0,
        ]);

        Sanctum::actingAs($acteurs['achatsUser']);
        $acces = $this->postJson("/api/v1/achats/fournisseurs/{$fournisseurA->id}/portail-acces", [
            'email' => 'fournisseur-a@test.local',
            'password' => 'password123',
        ]);

        $this->postJson('/api/v1/achats/commandes', [
            'fournisseur_id' => $fournisseurA->id,
            'lignes' => [['article_id' => $article->id, 'quantite' => 5, 'prix_unitaire' => 100]],
        ])->assertCreated();

        $this->postJson('/api/v1/achats/commandes', [
            'fournisseur_id' => $fournisseurB->id,
            'lignes' => [['article_id' => $article->id, 'quantite' => 3, 'prix_unitaire' => 100]],
        ])->assertCreated();

        $portailUser = \App\Models\User::find($acces->json('data.id'));
        Sanctum::actingAs($portailUser);

        $liste = $this->getJson('/api/v1/portail/commandes');
        $liste->assertOk();
        $this->assertCount(1, $liste->json('data'));
        $this->assertSame('Fournisseur A', $liste->json('data.0.fournisseur.nom'));
    }
}
