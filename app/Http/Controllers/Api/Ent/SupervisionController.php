<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class SupervisionController extends Controller
{
    public function apercu(): JsonResponse
    {
        $this->authorize('viewAny', Entreprise::class);

        return response()->json(['data' => [
            'entreprises_total' => Entreprise::count(),
            'entreprises_actives' => Entreprise::where('statut', 'actif')->count(),
            'entreprises_suspendues' => Entreprise::where('statut', 'suspendu')->count(),
            'entreprises_cloturees' => Entreprise::where('statut', 'cloture')->count(),
            'utilisateurs_total' => User::whereNotNull('entreprise_id')->count(),
            'utilisateurs_actifs' => User::whereNotNull('entreprise_id')->where('actif', true)->count(),
            'entreprises_recentes' => Entreprise::orderByDesc('created_at')->limit(5)->get(['id', 'raison_sociale', 'statut', 'created_at']),
        ]]);
    }
}
