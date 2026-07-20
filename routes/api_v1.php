<?php

use App\Http\Controllers\Api\Achats\ArticleController;
use App\Http\Controllers\Api\Achats\CommandeController;
use App\Http\Controllers\Api\Achats\DemandeAchatController;
use App\Http\Controllers\Api\Achats\FournisseurController;
use App\Http\Controllers\Api\Achats\ReceptionController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Cpt\CompteBancaireController;
use App\Http\Controllers\Api\Cpt\CompteComptableController;
use App\Http\Controllers\Api\Cpt\EcritureController;
use App\Http\Controllers\Api\Cpt\EtatFinancierController;
use App\Http\Controllers\Api\Cpt\ExerciceComptableController;
use App\Http\Controllers\Api\Cpt\JournalController;
use App\Http\Controllers\Api\Cpt\TaxeController;
use App\Http\Controllers\Api\Ent\DepartementController;
use App\Http\Controllers\Api\Ent\EntrepriseController;
use App\Http\Controllers\Api\Ent\EntrepriseModulesController;
use App\Http\Controllers\Api\Ent\PosteController;
use App\Http\Controllers\Api\Ent\RoleAdminController;
use App\Http\Controllers\Api\Ent\SiteController;
use App\Http\Controllers\Api\Ent\SupervisionController;
use App\Http\Controllers\Api\Fac\ClientController;
use App\Http\Controllers\Api\Fac\DevisController;
use App\Http\Controllers\Api\Fac\FactureController;
use App\Http\Controllers\Api\Fac\ProduitController;
use App\Http\Controllers\Api\Not\NotificationController;
use App\Http\Controllers\Api\Portail\PortailCommandeController;
use App\Http\Controllers\Api\Portail\PortailFactureController;
use App\Http\Controllers\Api\Presence\FeuilleDeTempsController;
use App\Http\Controllers\Api\Presence\PlanningController;
use App\Http\Controllers\Api\Presence\PointageController;
use App\Http\Controllers\Api\Presence\RegleHoraireController;
use App\Http\Controllers\Api\Rh\BulletinController;
use App\Http\Controllers\Api\Rh\CongeAbsenceController;
use App\Http\Controllers\Api\Rh\ContratController;
use App\Http\Controllers\Api\Rh\DocumentRhController;
use App\Http\Controllers\Api\Rh\ElementPaieController;
use App\Http\Controllers\Api\Rh\EmployeController;
use App\Http\Controllers\Api\Rpt\ReportingController;
use App\Http\Controllers\Api\Sup\ArticleConnaissanceController;
use App\Http\Controllers\Api\Sup\CategorieTicketController;
use App\Http\Controllers\Api\Sup\TicketController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::patch('auth/preferences-notifications', [AuthController::class, 'mettreAJourPreferencesNotifications']);

    // Console d'administration (Super Admin uniquement, appliqué par EntreprisePolicy)
    Route::prefix('admin')->group(function () {
        Route::apiResource('entreprises', EntrepriseController::class)->except(['destroy']);
        Route::post('entreprises/{entreprise}/suspendre', [EntrepriseController::class, 'suspendre']);
        Route::post('entreprises/{entreprise}/reactiver', [EntrepriseController::class, 'reactiver']);
        Route::post('entreprises/{entreprise}/cloturer', [EntrepriseController::class, 'cloturer']);
        Route::get('entreprises/{entreprise}/activites', [EntrepriseController::class, 'activites']);
        Route::get('entreprises/{entreprise}/modules/{module}', [EntrepriseModulesController::class, 'index']);

        Route::get('supervision', [SupervisionController::class, 'apercu']);

        Route::get('permissions-catalogue', [RoleAdminController::class, 'permissionsCatalogue']);
        Route::get('entreprises/{entreprise}/roles', [RoleAdminController::class, 'index']);
        Route::put('entreprises/{entreprise}/roles/{role}', [RoleAdminController::class, 'update']);
    });

    // Structure organisationnelle (module ENT)
    Route::apiResource('sites', SiteController::class);
    Route::apiResource('departements', DepartementController::class);
    Route::apiResource('postes', PosteController::class);

    // Module RH
    Route::prefix('rh')->group(function () {
        Route::apiResource('employes', EmployeController::class);
        Route::apiResource('contrats', ContratController::class);

        Route::apiResource('conges', CongeAbsenceController::class)
            ->parameters(['conges' => 'congeAbsence'])
            ->only(['index', 'store', 'show']);
        Route::post('conges/{congeAbsence}/valider-manager', [CongeAbsenceController::class, 'validerManager']);
        Route::post('conges/{congeAbsence}/valider-rh', [CongeAbsenceController::class, 'validerRh']);
        Route::post('conges/{congeAbsence}/refuser', [CongeAbsenceController::class, 'refuser']);

        Route::get('documents', [DocumentRhController::class, 'index']);
        Route::post('documents', [DocumentRhController::class, 'store']);
        Route::delete('documents/{documentRh}', [DocumentRhController::class, 'destroy']);

        Route::get('elements-paie', [ElementPaieController::class, 'index']);
        Route::post('elements-paie', [ElementPaieController::class, 'store']);
        Route::delete('elements-paie/{elementPaie}', [ElementPaieController::class, 'destroy']);

        Route::get('bulletins', [BulletinController::class, 'index']);
        Route::post('bulletins/generer', [BulletinController::class, 'genererPourPeriode']);
        Route::get('bulletins/{bulletin}/pdf', [BulletinController::class, 'telechargerPdf']);
    });

    // Module Présence
    Route::prefix('presence')->group(function () {
        Route::post('pointer', [PointageController::class, 'pointer']);
        Route::get('pointages', [PointageController::class, 'index']);
        Route::patch('pointages/{pointage}', [PointageController::class, 'corriger']);
        Route::get('tableau-temps-reel', [PointageController::class, 'tableauTempsReel']);

        Route::apiResource('regles-horaires', RegleHoraireController::class)
            ->parameters(['regles-horaires' => 'regleHoraire']);
        Route::apiResource('plannings', PlanningController::class);

        Route::get('feuilles-de-temps', [FeuilleDeTempsController::class, 'index']);
        Route::post('feuilles-de-temps/generer', [FeuilleDeTempsController::class, 'generer']);
        Route::post('feuilles-de-temps/{feuilleDeTemps}/valider', [FeuilleDeTempsController::class, 'valider']);
    });

    // Module Comptabilité & Finance
    Route::prefix('cpt')->group(function () {
        Route::apiResource('exercices-comptables', ExerciceComptableController::class)
            ->parameters(['exercices-comptables' => 'exerciceComptable'])
            ->only(['index', 'store', 'show']);
        Route::post('exercices-comptables/{exerciceComptable}/cloturer', [ExerciceComptableController::class, 'cloturer']);

        Route::apiResource('comptes-comptables', CompteComptableController::class)
            ->parameters(['comptes-comptables' => 'compteComptable']);
        Route::apiResource('journaux', JournalController::class)
            ->parameters(['journaux' => 'journal']);
        Route::apiResource('comptes-bancaires', CompteBancaireController::class)
            ->parameters(['comptes-bancaires' => 'compteBancaire']);
        Route::apiResource('taxes', TaxeController::class)
            ->parameters(['taxes' => 'taxe']);

        Route::apiResource('ecritures', EcritureController::class)->only(['index', 'store', 'show']);

        Route::get('etats/balance', [EtatFinancierController::class, 'balance']);
        Route::get('etats/compte-resultat', [EtatFinancierController::class, 'compteResultat']);
    });

    // Module Approvisionnement & Achats
    Route::prefix('achats')->group(function () {
        Route::apiResource('fournisseurs', FournisseurController::class);
        Route::post('fournisseurs/{fournisseur}/portail-acces', [FournisseurController::class, 'creerAccesPortail']);

        Route::get('articles/alertes', [ArticleController::class, 'alertes']);
        Route::apiResource('articles', ArticleController::class);

        Route::apiResource('demandes-achat', DemandeAchatController::class)
            ->parameters(['demandes-achat' => 'demandeAchat'])
            ->only(['index', 'store', 'show']);
        Route::post('demandes-achat/{demandeAchat}/valider', [DemandeAchatController::class, 'valider']);
        Route::post('demandes-achat/{demandeAchat}/refuser', [DemandeAchatController::class, 'refuser']);

        Route::apiResource('commandes', CommandeController::class)->only(['index', 'store', 'show']);
        Route::post('commandes/{commande}/receptions', [ReceptionController::class, 'store']);
    });

    // Module Facturation & Ventes
    Route::prefix('ventes')->group(function () {
        Route::apiResource('clients', ClientController::class);
        Route::post('clients/{client}/portail-acces', [ClientController::class, 'creerAccesPortail']);
        Route::apiResource('produits', ProduitController::class);

        Route::apiResource('devis', DevisController::class)
            ->parameters(['devis' => 'devis'])
            ->only(['index', 'store', 'show']);
        Route::post('devis/{devis}/accepter', [DevisController::class, 'accepter']);
        Route::post('devis/{devis}/refuser', [DevisController::class, 'refuser']);
        Route::post('devis/{devis}/convertir-facture', [DevisController::class, 'convertirEnFacture']);
        Route::get('devis/{devis}/pdf', [DevisController::class, 'telechargerPdf']);

        Route::apiResource('factures', FactureController::class)->only(['index', 'store', 'show', 'update']);
        Route::post('factures/{facture}/valider', [FactureController::class, 'valider']);
        Route::post('factures/{facture}/avoir', [FactureController::class, 'emettreAvoir']);
        Route::post('factures/{facture}/paiements', [FactureController::class, 'enregistrerPaiement']);
        Route::get('factures/{facture}/pdf', [FactureController::class, 'telechargerPdf']);
    });

    // Module Tickets & Support
    Route::prefix('support')->group(function () {
        Route::apiResource('categories-ticket', CategorieTicketController::class)
            ->parameters(['categories-ticket' => 'categorieTicket'])
            ->only(['index', 'store', 'update', 'destroy']);

        Route::apiResource('tickets', TicketController::class)->only(['index', 'store', 'show']);
        Route::post('tickets/{ticket}/statut', [TicketController::class, 'changerStatut']);
        Route::post('tickets/{ticket}/cloturer', [TicketController::class, 'cloturer']);
        Route::post('tickets/{ticket}/messages', [TicketController::class, 'ajouterMessage']);

        Route::apiResource('articles-connaissance', ArticleConnaissanceController::class)
            ->parameters(['articles-connaissance' => 'articleConnaissance'])
            ->only(['index', 'store', 'update', 'destroy']);
    });

    // Reporting & Tableaux de bord
    Route::prefix('reporting')->group(function () {
        Route::get('rh', [ReportingController::class, 'rh']);
        Route::get('finance', [ReportingController::class, 'finance']);
        Route::get('achats', [ReportingController::class, 'achats']);
        Route::get('support', [ReportingController::class, 'support']);
        Route::get('pdf', [ReportingController::class, 'pdf']);
    });

    // Notifications & Communication
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::patch('{notification}/lu', [NotificationController::class, 'marquerLu']);
        Route::post('marquer-tout-lu', [NotificationController::class, 'marquerToutLu']);
    });

    // Portail Client / Fournisseur (§3, acteur externe — accès en lecture seule
    // scopé à ses propres factures ou commandes)
    Route::prefix('portail')->middleware('portail')->group(function () {
        Route::get('factures', [PortailFactureController::class, 'index']);
        Route::get('factures/{facture}', [PortailFactureController::class, 'show']);
        Route::get('factures/{facture}/pdf', [PortailFactureController::class, 'telechargerPdf']);

        Route::get('commandes', [PortailCommandeController::class, 'index']);
        Route::get('commandes/{commande}', [PortailCommandeController::class, 'show']);
    });
});
