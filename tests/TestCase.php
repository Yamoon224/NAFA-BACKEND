<?php

namespace Tests;

use App\Models\Departement;
use App\Models\Employe;
use App\Models\Entreprise;
use App\Models\Poste;
use App\Models\Site;
use App\Models\User;
use App\Services\ComptabiliteProvisioningService;
use App\Services\RoleProvisioningService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    /**
     * Crée une entreprise avec sa structure de base (site/departement/poste),
     * ses rôles standards provisionnés, et retourne les acteurs courants
     * (admin, rh, manager, employe) avec leurs comptes User + Employe liés.
     */
    protected function creerEntrepriseDeTest(string $suffixe = ''): array
    {
        $entreprise = Entreprise::create([
            'raison_sociale' => "Entreprise Test{$suffixe}",
            'statut' => 'actif',
        ]);

        app(RoleProvisioningService::class)->provisionStandardRoles($entreprise);
        app(ComptabiliteProvisioningService::class)->provisionner($entreprise);

        $registrar = app(PermissionRegistrar::class);
        $registrar->setPermissionsTeamId($entreprise->id);

        $site = Site::create([
            'entreprise_id' => $entreprise->id,
            'nom' => "Site{$suffixe}",
            'latitude' => 5.320357,
            'longitude' => -4.016107,
            'rayon_metres' => 200,
        ]);

        $departement = Departement::create([
            'entreprise_id' => $entreprise->id,
            'site_id' => $site->id,
            'nom' => "Departement{$suffixe}",
        ]);

        $poste = Poste::create([
            'entreprise_id' => $entreprise->id,
            'departement_id' => $departement->id,
            'nom' => "Poste{$suffixe}",
        ]);

        $rhUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "RH{$suffixe}",
            'email' => "rh{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $rhUser->assignRole('responsable-rh');

        $managerUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "Manager{$suffixe}",
            'email' => "manager{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $managerUser->assignRole('manager');

        $employeUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "Employe{$suffixe}",
            'email' => "employe{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $employeUser->assignRole('employe');

        $comptableUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "Comptable{$suffixe}",
            'email' => "comptable{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $comptableUser->assignRole('comptable');

        $achatsUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "Achats{$suffixe}",
            'email' => "achats{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $achatsUser->assignRole('responsable-achats');

        $commercialUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "Commercial{$suffixe}",
            'email' => "commercial{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $commercialUser->assignRole('commercial-facturation');

        $agentSupportUser = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => "AgentSupport{$suffixe}",
            'email' => "support{$suffixe}@test.local",
            'password' => 'password',
            'actif' => true,
        ]);
        $agentSupportUser->assignRole('agent-support');

        $managerEmploye = Employe::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $managerUser->id,
            'site_id' => $site->id,
            'departement_id' => $departement->id,
            'poste_id' => $poste->id,
            'matricule' => "MGR{$suffixe}",
            'nom' => 'Manager',
            'prenom' => 'Test',
            'statut' => 'actif',
            'solde_conge_jours' => 24,
        ]);

        $employe = Employe::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $employeUser->id,
            'site_id' => $site->id,
            'departement_id' => $departement->id,
            'poste_id' => $poste->id,
            'manager_id' => $managerEmploye->id,
            'matricule' => "EMP{$suffixe}",
            'nom' => 'Employe',
            'prenom' => 'Test',
            'statut' => 'actif',
            'solde_conge_jours' => 24,
        ]);

        $registrar->setPermissionsTeamId(null);

        return compact(
            'entreprise', 'site', 'departement', 'poste',
            'rhUser', 'managerUser', 'employeUser', 'comptableUser', 'achatsUser', 'commercialUser', 'agentSupportUser',
            'managerEmploye', 'employe',
        );
    }

    protected function tokenPour(User $user): string
    {
        return $user->createToken('test')->plainTextToken;
    }
}
