<?php

namespace App\Services;

use App\Models\CompteComptable;
use App\Models\Entreprise;
use App\Models\ExerciceComptable;
use App\Models\Journal;

class ComptabiliteProvisioningService
{
    /**
     * Provisionne un socle comptable minimal pour une nouvelle entreprise :
     * exercice en cours, journaux et plan comptable de base, afin que la
     * génération automatique d'écritures (§5.5, §5.7) fonctionne dès la
     * création du compte, sans paramétrage manuel préalable.
     */
    public function provisionner(Entreprise $entreprise): void
    {
        ExerciceComptable::create([
            'entreprise_id' => $entreprise->id,
            'libelle' => (string) now()->year,
            'date_debut' => now()->startOfYear(),
            'date_fin' => now()->endOfYear(),
            'statut' => 'ouvert',
        ]);

        foreach ([
            ['code' => 'VE', 'libelle' => 'Journal des ventes', 'type' => 'ventes'],
            ['code' => 'AC', 'libelle' => 'Journal des achats', 'type' => 'achats'],
            ['code' => 'BQ', 'libelle' => 'Journal de banque', 'type' => 'banque'],
            ['code' => 'CA', 'libelle' => 'Journal de caisse', 'type' => 'caisse'],
            ['code' => 'OD', 'libelle' => 'Opérations diverses', 'type' => 'operations_diverses'],
        ] as $journal) {
            Journal::create($journal + ['entreprise_id' => $entreprise->id]);
        }

        foreach ([
            ['numero' => '401000', 'libelle' => 'Fournisseurs', 'type' => 'passif'],
            ['numero' => '411000', 'libelle' => 'Clients', 'type' => 'actif'],
            ['numero' => '445710', 'libelle' => 'TVA collectée', 'type' => 'passif'],
            ['numero' => '445660', 'libelle' => 'TVA déductible', 'type' => 'actif'],
            ['numero' => '512000', 'libelle' => 'Banque', 'type' => 'tresorerie'],
            ['numero' => '530000', 'libelle' => 'Caisse', 'type' => 'tresorerie'],
            ['numero' => '607000', 'libelle' => 'Achats de marchandises', 'type' => 'charge'],
            ['numero' => '706000', 'libelle' => 'Prestations de services', 'type' => 'produit'],
            ['numero' => '707000', 'libelle' => 'Ventes de marchandises', 'type' => 'produit'],
        ] as $compte) {
            CompteComptable::create($compte + ['entreprise_id' => $entreprise->id]);
        }
    }
}
