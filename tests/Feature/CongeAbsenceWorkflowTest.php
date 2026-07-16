<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CongeAbsenceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_workflow_complet_dune_demande_de_conge(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $employe = $acteurs['employe'];

        $soldeInitial = (float) $employe->solde_conge_jours;

        // 1. L'employé soumet sa demande.
        Sanctum::actingAs($acteurs['employeUser']);
        $store = $this->postJson('/api/v1/rh/conges', [
            'employe_id' => $employe->id,
            'type' => 'conge_paye',
            'date_debut' => '2026-08-03',
            'date_fin' => '2026-08-05',
            'nombre_jours' => 3,
            'motif' => 'Vacances',
        ]);

        $store->assertCreated()->assertJsonPath('data.statut', 'soumis');
        $congeId = $store->json('data.id');

        // Le solde n'est pas encore décrémenté à la soumission.
        $this->assertSame($soldeInitial, (float) $employe->fresh()->solde_conge_jours);

        // 2. Le manager valide.
        Sanctum::actingAs($acteurs['managerUser']);
        $validationManager = $this->postJson("/api/v1/rh/conges/{$congeId}/valider-manager");
        $validationManager->assertOk()->assertJsonPath('data.statut', 'valide_manager');

        // Toujours pas décrémenté après la seule validation manager.
        $this->assertSame($soldeInitial, (float) $employe->fresh()->solde_conge_jours);

        // 3. Le RH valide définitivement : le solde est décrémenté ici, pas avant.
        Sanctum::actingAs($acteurs['rhUser']);
        $validationRh = $this->postJson("/api/v1/rh/conges/{$congeId}/valider-rh");
        $validationRh->assertOk()->assertJsonPath('data.statut', 'valide_rh');

        $this->assertSame($soldeInitial - 3, (float) $employe->fresh()->solde_conge_jours);
    }

    public function test_un_employe_ne_peut_pas_demander_un_conge_pour_un_collegue(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        Sanctum::actingAs($acteurs['employeUser']);

        $response = $this->postJson('/api/v1/rh/conges', [
            'employe_id' => $acteurs['managerEmploye']->id,
            'type' => 'conge_paye',
            'date_debut' => '2026-08-03',
            'date_fin' => '2026-08-05',
            'nombre_jours' => 3,
        ]);

        $response->assertForbidden();
    }

    public function test_un_manager_ne_peut_pas_valider_une_demande_hors_de_son_equipe(): void
    {
        $a = $this->creerEntrepriseDeTest('A');

        Sanctum::actingAs($a['employeUser']);
        $store = $this->postJson('/api/v1/rh/conges', [
            'employe_id' => $a['employe']->id,
            'type' => 'conge_paye',
            'date_debut' => '2026-08-03',
            'date_fin' => '2026-08-05',
            'nombre_jours' => 3,
        ]);

        $congeId = $store->json('data.id');

        // Un autre manager, dans une autre entreprise, ne doit même pas voir la ressource.
        $b = $this->creerEntrepriseDeTest('B');
        Sanctum::actingAs($b['managerUser']);

        $response = $this->postJson("/api/v1/rh/conges/{$congeId}/valider-manager");

        $response->assertNotFound();
    }
}
