<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Http\Resources\ClientResource;
use App\Http\Resources\CongeAbsenceResource;
use App\Http\Resources\DemandeAchatResource;
use App\Http\Resources\EcritureResource;
use App\Http\Resources\EmployeResource;
use App\Http\Resources\FactureResource;
use App\Http\Resources\FeuilleDeTempsResource;
use App\Http\Resources\PointageResource;
use App\Http\Resources\TicketResource;
use App\Models\Article;
use App\Models\Client;
use App\Models\CongeAbsence;
use App\Models\DemandeAchat;
use App\Models\Ecriture;
use App\Models\Employe;
use App\Models\Entreprise;
use App\Models\Facture;
use App\Models\FeuilleDeTemps;
use App\Models\Pointage;
use App\Models\Ticket;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EntrepriseModulesController extends Controller
{
    /**
     * Modèle, resource et relations à charger pour chaque module du menu
     * entreprise, consultable en lecture seule depuis la console admin.
     */
    private const MODULES = [
        'employes' => [Employe::class, EmployeResource::class, ['site', 'departement', 'poste']],
        'conges' => [CongeAbsence::class, CongeAbsenceResource::class, ['employe']],
        'feuilles-de-temps' => [FeuilleDeTemps::class, FeuilleDeTempsResource::class, ['employe']],
        'pointages' => [Pointage::class, PointageResource::class, ['employe']],
        'demandes-achat' => [DemandeAchat::class, DemandeAchatResource::class, ['demandeur', 'lignes']],
        'articles' => [Article::class, ArticleResource::class, []],
        'clients' => [Client::class, ClientResource::class, []],
        'factures' => [Facture::class, FactureResource::class, ['client']],
        'ecritures' => [Ecriture::class, EcritureResource::class, ['journal', 'lignes']],
        'tickets' => [Ticket::class, TicketResource::class, ['categorie', 'demandeur', 'assigneA']],
    ];

    public function index(Entreprise $entreprise, string $module): AnonymousResourceCollection
    {
        $this->authorize('view', $entreprise);

        abort_unless(array_key_exists($module, self::MODULES), 404);
        [$modelClass, $resourceClass, $relations] = self::MODULES[$module];

        $enregistrements = $modelClass::where('entreprise_id', $entreprise->id)
            ->with($relations)
            ->latest()
            ->limit(200)
            ->get();

        return $resourceClass::collection($enregistrements);
    }
}
