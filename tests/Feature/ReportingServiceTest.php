<?php

namespace Tests\Feature;

use App\Services\ReportingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ReportingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_sections_accessibles_ne_contient_que_ce_que_lutilisateur_peut_voir(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $service = app(ReportingService::class);

        // En dehors d'une requête HTTP, EnsureEntrepriseContext ne positionne pas
        // le contexte d'équipe Spatie : il faut le faire explicitement ici.
        app(PermissionRegistrar::class)->setPermissionsTeamId($acteurs['entreprise']->id);

        // L'employé n'a aucune des permissions de reporting : aucune section.
        $this->assertSame([], $service->sectionsAccessibles($acteurs['employeUser']));

        // Le RH voit uniquement la section RH.
        $sectionsRh = $service->sectionsAccessibles($acteurs['rhUser']);
        $this->assertArrayHasKey('rh', $sectionsRh);
        $this->assertArrayNotHasKey('finance', $sectionsRh);
        $this->assertArrayNotHasKey('achats', $sectionsRh);
        $this->assertArrayNotHasKey('support', $sectionsRh);

        $this->assertTrue($service->peutVoirAchats($acteurs['achatsUser']));
        $this->assertTrue($service->peutVoirFinance($acteurs['commercialUser']));
        $this->assertTrue($service->peutVoirSupport($acteurs['agentSupportUser']));
    }

    public function test_donnees_rh_reflete_leffectif_actif(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $service = app(ReportingService::class);

        $donnees = $service->donneesRh();

        // Le helper de test crée 2 employés actifs (manager + employé).
        $this->assertSame(2, $donnees['effectif_total']);
    }
}
