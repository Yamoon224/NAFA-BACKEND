<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_admin_ne_voit_que_les_employes_de_sa_propre_entreprise(): void
    {
        $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $token = $this->tokenPour($b['rhUser']);

        $response = $this->getJson('/api/v1/rh/employes', ['Authorization' => "Bearer {$token}"]);

        $response->assertOk();
        $ids = collect($response->json('data'))->pluck('id')->all();

        $this->assertContains($b['employe']->id, $ids);
        $this->assertContains($b['managerEmploye']->id, $ids);
        $this->assertCount(2, $ids); // uniquement les employés de l'entreprise B
    }

    public function test_un_admin_ne_peut_pas_acceder_a_un_employe_dune_autre_entreprise(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $token = $this->tokenPour($b['rhUser']);

        $response = $this->getJson("/api/v1/rh/employes/{$a['employe']->id}", ['Authorization' => "Bearer {$token}"]);

        $response->assertNotFound();
    }

    public function test_chaque_entreprise_possede_sa_propre_instance_du_role_standard(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $roleA = Role::where('name', 'responsable-rh')->where('entreprise_id', $a['entreprise']->id)->first();
        $roleB = Role::where('name', 'responsable-rh')->where('entreprise_id', $b['entreprise']->id)->first();

        $this->assertNotNull($roleA);
        $this->assertNotNull($roleB);
        $this->assertNotEquals($roleA->id, $roleB->id);
    }

    public function test_un_admin_ne_peut_pas_rattacher_un_employe_a_un_manager_dune_autre_entreprise(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $token = $this->tokenPour($a['rhUser']);

        $response = $this->putJson("/api/v1/rh/employes/{$a['employe']->id}", [
            'manager_id' => $b['managerEmploye']->id,
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('manager_id');
    }

    public function test_un_admin_ne_peut_pas_creer_un_contrat_pour_un_employe_dune_autre_entreprise(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');

        $token = $this->tokenPour($a['rhUser']);

        $response = $this->postJson('/api/v1/rh/contrats', [
            'employe_id' => $b['employe']->id,
            'type' => 'cdi',
            'date_debut' => '2026-01-01',
            'salaire_base' => 100000,
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('employe_id');
    }
}
