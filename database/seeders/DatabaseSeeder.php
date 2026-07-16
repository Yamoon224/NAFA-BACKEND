<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Employe;
use App\Models\Entreprise;
use App\Models\Poste;
use App\Models\Site;
use App\Models\User;
use App\Services\RoleProvisioningService;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = app(RoleProvisioningService::class);
        $registrar = app(PermissionRegistrar::class);

        // --- Super administrateur (plateforme, sans entreprise) ---
        $superAdmin = new User([
            'entreprise_id' => null,
            'name' => 'Super Admin',
            'email' => 'superadmin@nafa.test',
            'password' => 'password',
            'actif' => true,
        ]);
        $superAdmin->est_super_admin = true;
        $superAdmin->save();

        // --- Entreprise de démonstration ---
        $entreprise = Entreprise::create([
            'raison_sociale' => 'Nafa Demo SARL',
            'identifiant_legal' => 'NAFA-DEMO-0001',
            'email' => 'contact@nafa-demo.test',
            'telephone' => '+225 00 00 00 00',
            'adresse' => 'Abidjan, Côte d\'Ivoire',
            'devise' => 'XOF',
            'langue' => 'fr',
            'fuseau_horaire' => 'Africa/Abidjan',
            'statut' => 'actif',
            'modules_actifs' => ['ADM', 'ENT', 'RH', 'PRE'],
            'limite_employes' => 50,
        ]);

        $roles->provisionStandardRoles($entreprise);
        $registrar->setPermissionsTeamId($entreprise->id);

        $site = Site::create([
            'entreprise_id' => $entreprise->id,
            'nom' => 'Siège social',
            'adresse' => 'Plateau, Abidjan',
            'latitude' => 5.320357,
            'longitude' => -4.016107,
            'rayon_metres' => 200,
        ]);

        $departement = Departement::create([
            'entreprise_id' => $entreprise->id,
            'site_id' => $site->id,
            'nom' => 'Ressources Humaines',
        ]);

        $poste = Poste::create([
            'entreprise_id' => $entreprise->id,
            'departement_id' => $departement->id,
            'nom' => 'Responsable RH',
        ]);

        $usersData = [
            ['role' => 'admin-entreprise', 'name' => 'Admin Entreprise', 'email' => 'admin@nafa-demo.test'],
            ['role' => 'responsable-rh', 'name' => 'Responsable RH', 'email' => 'rh@nafa-demo.test'],
            ['role' => 'manager', 'name' => 'Manager Équipe', 'email' => 'manager@nafa-demo.test'],
            ['role' => 'employe', 'name' => 'Employé Démo', 'email' => 'employe@nafa-demo.test'],
        ];

        $createdUsers = [];

        foreach ($usersData as $data) {
            $user = User::create([
                'entreprise_id' => $entreprise->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => 'password',
                'actif' => true,
            ]);

            $user->assignRole($data['role']);
            $createdUsers[$data['role']] = $user;
        }

        $managerEmploye = Employe::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $createdUsers['manager']->id,
            'site_id' => $site->id,
            'departement_id' => $departement->id,
            'poste_id' => $poste->id,
            'matricule' => 'EMP-0001',
            'nom' => 'Équipe',
            'prenom' => 'Manager',
            'email' => 'manager@nafa-demo.test',
            'date_embauche' => now()->subYears(3),
            'statut' => 'actif',
            'solde_conge_jours' => 18,
        ]);

        Employe::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $createdUsers['employe']->id,
            'site_id' => $site->id,
            'departement_id' => $departement->id,
            'poste_id' => $poste->id,
            'manager_id' => $managerEmploye->id,
            'matricule' => 'EMP-0002',
            'nom' => 'Démo',
            'prenom' => 'Employé',
            'email' => 'employe@nafa-demo.test',
            'date_embauche' => now()->subYear(),
            'statut' => 'actif',
            'solde_conge_jours' => 24,
        ]);
    }
}
