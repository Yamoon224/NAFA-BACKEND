<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminSupervisionEtRolesTest extends TestCase
{
    use RefreshDatabase;

    private function creerSuperAdmin(): User
    {
        $superAdmin = new User([
            'entreprise_id' => null,
            'name' => 'Super Admin Test',
            'email' => 'superadmin-test@nafa.test',
            'password' => 'password',
            'actif' => true,
        ]);
        $superAdmin->est_super_admin = true;
        $superAdmin->save();

        return $superAdmin;
    }

    public function test_un_utilisateur_normal_ne_peut_pas_acceder_a_la_supervision(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        Sanctum::actingAs($acteurs['rhUser']);
        $response = $this->getJson('/api/v1/admin/supervision');

        $response->assertForbidden();
    }

    public function test_le_super_admin_voit_les_statistiques_de_supervision(): void
    {
        $this->creerEntrepriseDeTest('A');
        $this->creerEntrepriseDeTest('B');
        $superAdmin = $this->creerSuperAdmin();

        Sanctum::actingAs($superAdmin);
        $response = $this->getJson('/api/v1/admin/supervision');

        $response->assertOk();
        $this->assertSame(2, $response->json('data.entreprises_total'));
    }

    public function test_le_super_admin_peut_modifier_les_permissions_dun_role_et_leffet_est_immediat(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $superAdmin = $this->creerSuperAdmin();

        $roleManager = Role::where('entreprise_id', $acteurs['entreprise']->id)->where('name', 'manager')->first();

        Sanctum::actingAs($superAdmin);
        $update = $this->putJson(
            "/api/v1/admin/entreprises/{$acteurs['entreprise']->id}/roles/{$roleManager->id}",
            ['permissions' => ['rh.employes.voir']],
        );
        $update->assertOk();
        $this->assertSame(['rh.employes.voir'], $update->json('data.permissions'));

        // Le manager a perdu presence.voir_equipe : le tableau de présence lui est désormais refusé.
        Sanctum::actingAs($acteurs['managerUser']);
        $this->getJson('/api/v1/presence/tableau-temps-reel')->assertForbidden();
    }

    public function test_un_super_admin_ne_peut_pas_modifier_un_role_dune_autre_entreprise_via_lurl(): void
    {
        $a = $this->creerEntrepriseDeTest('A');
        $b = $this->creerEntrepriseDeTest('B');
        $superAdmin = $this->creerSuperAdmin();

        $roleDeB = Role::where('entreprise_id', $b['entreprise']->id)->where('name', 'manager')->first();

        Sanctum::actingAs($superAdmin);
        $response = $this->putJson(
            "/api/v1/admin/entreprises/{$a['entreprise']->id}/roles/{$roleDeB->id}",
            ['permissions' => []],
        );

        $response->assertNotFound();
    }
}
