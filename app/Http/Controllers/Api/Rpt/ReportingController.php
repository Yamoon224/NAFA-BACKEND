<?php

namespace App\Http\Controllers\Api\Rpt;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CongeAbsence;
use App\Models\Employe;
use App\Models\Facture;
use App\Models\Pointage;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportingController extends Controller
{
    public function rh(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('rh.employes.voir'), 403);

        $effectifTotal = Employe::where('statut', 'actif')->count();

        $presentsAujourdhui = Pointage::whereDate('horodatage', now()->toDateString())
            ->where('type', 'entree')
            ->distinct('employe_id')
            ->count('employe_id');

        $congesEnCours = CongeAbsence::where('statut', 'valide_rh')
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->count();

        $congesEnAttente = CongeAbsence::whereIn('statut', ['soumis', 'valide_manager'])->count();

        return response()->json(['data' => [
            'effectif_total' => $effectifTotal,
            'taux_presence' => $effectifTotal > 0 ? round($presentsAujourdhui / $effectifTotal * 100, 1) : 0,
            'conges_en_cours' => $congesEnCours,
            'conges_en_attente_validation' => $congesEnAttente,
        ]]);
    }

    public function finance(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('ventes.factures.gerer') || $request->user()->can('cpt.ecritures.voir'), 403);

        $anneeEnCours = now()->year;

        $chiffreAffaires = Facture::whereIn('statut', ['validee', 'partiellement_payee', 'payee'])
            ->where('type', '!=', 'avoir')
            ->whereYear('date_facture', $anneeEnCours)
            ->sum('montant_ht');

        $encours = Facture::whereIn('statut', ['validee', 'partiellement_payee'])
            ->selectRaw('COALESCE(SUM(montant_ttc - montant_paye), 0) as total')
            ->value('total');

        $facturesEnRetard = Facture::whereIn('statut', ['validee', 'partiellement_payee'])
            ->whereNotNull('date_echeance')
            ->where('date_echeance', '<', now())
            ->count();

        return response()->json(['data' => [
            'chiffre_affaires_annee' => round((float) $chiffreAffaires, 2),
            'encours_clients' => round((float) $encours, 2),
            'factures_en_retard' => $facturesEnRetard,
        ]]);
    }

    public function achats(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('achats.stock.voir'), 403);

        $articlesSousLeSeuil = Article::whereNotNull('seuil_reapprovisionnement')
            ->whereColumn('stock_actuel', '<', 'seuil_reapprovisionnement')
            ->count();

        return response()->json(['data' => [
            'articles_sous_le_seuil' => $articlesSousLeSeuil,
            'valeur_stock' => round((float) Article::selectRaw('COALESCE(SUM(stock_actuel * prix_achat), 0) as v')->value('v'), 2),
        ]]);
    }

    public function support(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('support.tickets.voir_tous'), 403);

        $ticketsOuverts = Ticket::whereIn('statut', ['nouveau', 'en_cours', 'en_attente'])->count();

        $ticketsResolus = Ticket::whereNotNull('resolu_le')->get();
        $tempsMoyenMinutes = $ticketsResolus->isEmpty()
            ? 0
            : (int) round($ticketsResolus->avg(fn (Ticket $t) => $t->ouvert_le->diffInMinutes($t->resolu_le)));

        return response()->json(['data' => [
            'tickets_ouverts' => $ticketsOuverts,
            'tickets_en_retard' => Ticket::whereIn('statut', ['nouveau', 'en_cours'])->get()->filter->estEnRetard()->count(),
            'temps_moyen_resolution_minutes' => $tempsMoyenMinutes,
        ]]);
    }
}
