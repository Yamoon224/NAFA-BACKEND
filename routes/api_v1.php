<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Ent\DepartementController;
use App\Http\Controllers\Api\Ent\EntrepriseController;
use App\Http\Controllers\Api\Ent\PosteController;
use App\Http\Controllers\Api\Ent\SiteController;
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
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);

    // Console d'administration (Super Admin uniquement, appliqué par EntreprisePolicy)
    Route::prefix('admin')->group(function () {
        Route::apiResource('entreprises', EntrepriseController::class)->except(['destroy']);
        Route::post('entreprises/{entreprise}/suspendre', [EntrepriseController::class, 'suspendre']);
        Route::post('entreprises/{entreprise}/reactiver', [EntrepriseController::class, 'reactiver']);
        Route::post('entreprises/{entreprise}/cloturer', [EntrepriseController::class, 'cloturer']);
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
});
