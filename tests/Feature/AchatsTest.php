<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Fournisseur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AchatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_commande_ne_peut_pas_etre_creee_a_partir_dune_demande_non_validee(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        $fournisseur = Fournisseur::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'nom' => 'Fournisseur Test',
            'statut' => 'actif',
        ]);
        $article = Article::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'reference' => 'ART-T1',
            'nom' => 'Article Test',
            'stock_actuel' => 0,
        ]);

        Sanctum::actingAs($acteurs['employeUser']);
        $demande = $this->postJson('/api/v1/achats/demandes-achat', [
            'lignes' => [['article_id' => $article->id, 'quantite' => 3]],
        ]);
        $demandeId = $demande->json('data.id');

        Sanctum::actingAs($acteurs['achatsUser']);
        $response = $this->postJson('/api/v1/achats/commandes', [
            'fournisseur_id' => $fournisseur->id,
            'demande_achat_id' => $demandeId,
            'lignes' => [['article_id' => $article->id, 'quantite' => 3, 'prix_unitaire' => 1000]],
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('demande_achat_id');
    }

    public function test_la_reception_met_a_jour_le_stock_et_le_statut_de_la_commande(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        $fournisseur = Fournisseur::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'nom' => 'Fournisseur Test',
            'statut' => 'actif',
        ]);
        $article = Article::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'reference' => 'ART-T2',
            'nom' => 'Article Test',
            'stock_actuel' => 10,
        ]);

        Sanctum::actingAs($acteurs['achatsUser']);

        $commande = $this->postJson('/api/v1/achats/commandes', [
            'fournisseur_id' => $fournisseur->id,
            'lignes' => [['article_id' => $article->id, 'quantite' => 8, 'prix_unitaire' => 500]],
        ]);
        $commandeId = $commande->json('data.id');
        $ligneId = $commande->json('data.lignes.0.id');

        // Réception partielle : 5 sur 8.
        $reception1 = $this->postJson("/api/v1/achats/commandes/{$commandeId}/receptions", [
            'lignes' => [['commande_ligne_id' => $ligneId, 'quantite_recue' => 5]],
        ]);
        $reception1->assertCreated()->assertJsonPath('data.statut', 'partielle');
        $this->assertSame(15.0, (float) $article->fresh()->stock_actuel);

        $commandeApresPartielle = $this->getJson("/api/v1/achats/commandes/{$commandeId}");
        $commandeApresPartielle->assertJsonPath('data.statut', 'partiellement_recue');

        // Réception du solde : 3 restants.
        $reception2 = $this->postJson("/api/v1/achats/commandes/{$commandeId}/receptions", [
            'lignes' => [['commande_ligne_id' => $ligneId, 'quantite_recue' => 3]],
        ]);
        $reception2->assertCreated()->assertJsonPath('data.statut', 'totale');
        $this->assertSame(18.0, (float) $article->fresh()->stock_actuel);

        $commandeFinale = $this->getJson("/api/v1/achats/commandes/{$commandeId}");
        $commandeFinale->assertJsonPath('data.statut', 'recue');
    }

    public function test_impossible_de_recevoir_plus_que_la_quantite_commandee(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        $fournisseur = Fournisseur::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'nom' => 'Fournisseur Test',
            'statut' => 'actif',
        ]);
        $article = Article::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'reference' => 'ART-T3',
            'nom' => 'Article Test',
            'stock_actuel' => 0,
        ]);

        Sanctum::actingAs($acteurs['achatsUser']);

        $commande = $this->postJson('/api/v1/achats/commandes', [
            'fournisseur_id' => $fournisseur->id,
            'lignes' => [['article_id' => $article->id, 'quantite' => 2, 'prix_unitaire' => 500]],
        ]);
        $commandeId = $commande->json('data.id');
        $ligneId = $commande->json('data.lignes.0.id');

        $response = $this->postJson("/api/v1/achats/commandes/{$commandeId}/receptions", [
            'lignes' => [['commande_ligne_id' => $ligneId, 'quantite_recue' => 5]],
        ]);

        $response->assertUnprocessable();
    }
}
