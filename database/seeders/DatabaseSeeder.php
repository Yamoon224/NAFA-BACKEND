<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Client;
use App\Models\Departement;
use App\Models\Employe;
use App\Models\Entreprise;
use App\Models\Fournisseur;
use App\Models\Poste;
use App\Models\Produit;
use App\Models\Site;
use App\Models\User;
use App\Services\ComptabiliteProvisioningService;
use App\Services\RoleProvisioningService;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = app(RoleProvisioningService::class);
        $comptabilite = app(ComptabiliteProvisioningService::class);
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
            'modules_actifs' => ['ADM', 'ENT', 'RH', 'PRE', 'CPT', 'APP', 'FAC', 'SUP', 'RPT', 'NOT'],
            'limite_employes' => 50,
        ]);

        $roles->provisionStandardRoles($entreprise);
        $comptabilite->provisionner($entreprise);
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
            ['role' => 'comptable', 'name' => 'Comptable Démo', 'email' => 'comptable@nafa-demo.test'],
            ['role' => 'responsable-achats', 'name' => 'Responsable Achats', 'email' => 'achats@nafa-demo.test'],
            ['role' => 'commercial-facturation', 'name' => 'Commercial Démo', 'email' => 'commercial@nafa-demo.test'],
            ['role' => 'agent-support', 'name' => 'Agent Support', 'email' => 'support@nafa-demo.test'],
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

        // --- Données de démonstration Achats & Ventes ---
        Fournisseur::create([
            'entreprise_id' => $entreprise->id,
            'nom' => 'Fournisseur Demo SARL',
            'email' => 'contact@fournisseur-demo.test',
            'statut' => 'actif',
        ]);

        Article::create([
            'entreprise_id' => $entreprise->id,
            'reference' => 'ART-0001',
            'nom' => 'Ramette de papier A4',
            'unite' => 'unité',
            'prix_achat' => 3500,
            'stock_actuel' => 20,
            'seuil_reapprovisionnement' => 10,
        ]);

        Client::create([
            'entreprise_id' => $entreprise->id,
            'nom' => 'Client Demo SARL',
            'email' => 'contact@client-demo.test',
            'statut' => 'actif',
        ]);

        Produit::create([
            'entreprise_id' => $entreprise->id,
            'reference' => 'PRD-0001',
            'nom' => 'Prestation de conseil',
            'unite' => 'jour',
            'prix_unitaire' => 150000,
        ]);
    }
}
