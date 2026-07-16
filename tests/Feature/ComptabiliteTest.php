<?php

namespace Tests\Feature;

use App\Models\CompteComptable;
use App\Models\ExerciceComptable;
use App\Models\Journal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComptabiliteTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_ecriture_desequilibree_est_rejetee(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $token = $this->tokenPour($acteurs['comptableUser']);

        $exercice = ExerciceComptable::where('entreprise_id', $acteurs['entreprise']->id)->first();
        $journal = Journal::where('entreprise_id', $acteurs['entreprise']->id)->where('code', 'OD')->first();
        $compteClient = CompteComptable::where('entreprise_id', $acteurs['entreprise']->id)->where('numero', '411000')->first();
        $compteVentes = CompteComptable::where('entreprise_id', $acteurs['entreprise']->id)->where('numero', '706000')->first();

        $response = $this->postJson('/api/v1/cpt/ecritures', [
            'exercice_comptable_id' => $exercice->id,
            'journal_id' => $journal->id,
            'date_ecriture' => now()->toDateString(),
            'libelle' => 'Écriture déséquilibrée',
            'lignes' => [
                ['compte_comptable_id' => $compteClient->id, 'debit' => 1000, 'credit' => 0],
                ['compte_comptable_id' => $compteVentes->id, 'debit' => 0, 'credit' => 500],
            ],
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('lignes');
    }

    public function test_une_ecriture_equilibree_est_acceptee(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $token = $this->tokenPour($acteurs['comptableUser']);

        $exercice = ExerciceComptable::where('entreprise_id', $acteurs['entreprise']->id)->first();
        $journal = Journal::where('entreprise_id', $acteurs['entreprise']->id)->where('code', 'OD')->first();
        $compteClient = CompteComptable::where('entreprise_id', $acteurs['entreprise']->id)->where('numero', '411000')->first();
        $compteVentes = CompteComptable::where('entreprise_id', $acteurs['entreprise']->id)->where('numero', '706000')->first();

        $response = $this->postJson('/api/v1/cpt/ecritures', [
            'exercice_comptable_id' => $exercice->id,
            'journal_id' => $journal->id,
            'date_ecriture' => now()->toDateString(),
            'libelle' => 'Écriture équilibrée',
            'lignes' => [
                ['compte_comptable_id' => $compteClient->id, 'debit' => 1000, 'credit' => 0],
                ['compte_comptable_id' => $compteVentes->id, 'debit' => 0, 'credit' => 1000],
            ],
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertCreated();
        $this->assertSame(1000.0, (float) $response->json('data.total_debit'));
        $this->assertSame(1000.0, (float) $response->json('data.total_credit'));
    }

    public function test_un_exercice_cloture_naccepte_plus_decriture(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $token = $this->tokenPour($acteurs['comptableUser']);

        $exercice = ExerciceComptable::where('entreprise_id', $acteurs['entreprise']->id)->first();
        $exercice->update(['statut' => 'cloture']);

        $journal = Journal::where('entreprise_id', $acteurs['entreprise']->id)->where('code', 'OD')->first();
        $compteClient = CompteComptable::where('entreprise_id', $acteurs['entreprise']->id)->where('numero', '411000')->first();
        $compteVentes = CompteComptable::where('entreprise_id', $acteurs['entreprise']->id)->where('numero', '706000')->first();

        $response = $this->postJson('/api/v1/cpt/ecritures', [
            'exercice_comptable_id' => $exercice->id,
            'journal_id' => $journal->id,
            'date_ecriture' => now()->toDateString(),
            'libelle' => 'Écriture sur exercice clôturé',
            'lignes' => [
                ['compte_comptable_id' => $compteClient->id, 'debit' => 1000, 'credit' => 0],
                ['compte_comptable_id' => $compteVentes->id, 'debit' => 0, 'credit' => 1000],
            ],
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('exercice_comptable_id');
    }
}
