<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Models\CompteComptable;
use App\Models\Ecriture;
use App\Models\ExerciceComptable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EtatFinancierController extends Controller
{
    public function balance(Request $request): JsonResponse
    {
        $this->authorize('gererCompta', Ecriture::class);

        $exercice = ExerciceComptable::findOrFail($request->query('exercice_comptable_id'));

        $lignes = CompteComptable::query()
            ->withSum(['lignesEcriture as total_debit' => fn ($q) => $q->whereHas(
                'ecriture',
                fn ($q) => $q->where('exercice_comptable_id', $exercice->id)
            )], 'debit')
            ->withSum(['lignesEcriture as total_credit' => fn ($q) => $q->whereHas(
                'ecriture',
                fn ($q) => $q->where('exercice_comptable_id', $exercice->id)
            )], 'credit')
            ->orderBy('numero')
            ->get()
            ->map(fn (CompteComptable $c) => [
                'numero' => $c->numero,
                'libelle' => $c->libelle,
                'total_debit' => (float) ($c->total_debit ?? 0),
                'total_credit' => (float) ($c->total_credit ?? 0),
                'solde' => round((float) ($c->total_debit ?? 0) - (float) ($c->total_credit ?? 0), 2),
            ])
            ->filter(fn ($ligne) => $ligne['total_debit'] > 0 || $ligne['total_credit'] > 0)
            ->values();

        return response()->json(['data' => $lignes]);
    }

    public function compteResultat(Request $request): JsonResponse
    {
        $this->authorize('gererCompta', Ecriture::class);

        $exercice = ExerciceComptable::findOrFail($request->query('exercice_comptable_id'));

        $totaux = CompteComptable::query()
            ->whereIn('type', ['produit', 'charge'])
            ->withSum(['lignesEcriture as total_debit' => fn ($q) => $q->whereHas(
                'ecriture',
                fn ($q) => $q->where('exercice_comptable_id', $exercice->id)
            )], 'debit')
            ->withSum(['lignesEcriture as total_credit' => fn ($q) => $q->whereHas(
                'ecriture',
                fn ($q) => $q->where('exercice_comptable_id', $exercice->id)
            )], 'credit')
            ->get();

        $totalProduits = $totaux->where('type', 'produit')->sum(fn ($c) => (float) ($c->total_credit ?? 0) - (float) ($c->total_debit ?? 0));
        $totalCharges = $totaux->where('type', 'charge')->sum(fn ($c) => (float) ($c->total_debit ?? 0) - (float) ($c->total_credit ?? 0));

        return response()->json(['data' => [
            'total_produits' => round($totalProduits, 2),
            'total_charges' => round($totalCharges, 2),
            'resultat_net' => round($totalProduits - $totalCharges, 2),
        ]]);
    }
}
