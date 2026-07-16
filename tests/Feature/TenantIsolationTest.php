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
}
