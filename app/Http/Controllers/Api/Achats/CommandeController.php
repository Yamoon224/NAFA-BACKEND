<?php

namespace App\Http\Controllers\Api\Achats;

use App\Http\Controllers\Controller;
use App\Http\Requests\Achats\StoreCommandeRequest;
use App\Http\Resources\CommandeResource;
use App\Models\Commande;
use App\Services\CommandeService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommandeController extends Controller
{
    public function __construct(private readonly CommandeService $commandeService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $commandes = Commande::query()
            ->with(['fournisseur', 'lignes.article'])
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderByDesc('date_commande')
            ->get();

        return CommandeResource::collection($commandes);
    }

    public function store(StoreCommandeRequest $request): CommandeResource
    {
        $this->authorize('gererCommandes', Commande::class);

        $data = $request->validated();

        $commande = $this->commandeService->creer(
            $request->user()->entreprise_id,
            $data['fournisseur_id'],
            $data['demande_achat_id'] ?? null,
            $data['lignes'],
        );

        return new CommandeResource($commande->load(['fournisseur', 'lignes.article']));
    }

    public function show(Commande $commande): CommandeResource
    {
        return new CommandeResource($commande->load(['fournisseur', 'lignes.article', 'receptions']));
    }
}
