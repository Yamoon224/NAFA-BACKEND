<?php

namespace App\Http\Controllers\Api\Portail;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommandeResource;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PortailCommandeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $commandes = Commande::where('fournisseur_id', $request->user()->fournisseur_id)
            ->with(['fournisseur', 'lignes.article'])
            ->orderByDesc('date_commande')
            ->get();

        return CommandeResource::collection($commandes);
    }

    public function show(Request $request, Commande $commande): CommandeResource
    {
        abort_unless($commande->fournisseur_id === $request->user()->fournisseur_id, 404);

        return new CommandeResource($commande->load(['fournisseur', 'lignes.article', 'receptions']));
    }
}
