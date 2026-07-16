<?php

namespace App\Http\Controllers\Api\Achats;

use App\Http\Controllers\Controller;
use App\Http\Requests\Achats\StoreDemandeAchatRequest;
use App\Http\Resources\DemandeAchatResource;
use App\Models\DemandeAchat;
use App\Services\DemandeAchatService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class DemandeAchatController extends Controller
{
    public function __construct(private readonly DemandeAchatService $demandeAchatService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = DemandeAchat::query()->with(['demandeur', 'lignes.article']);

        if (! $user->can('achats.demandes.valider')) {
            $query->where('demandeur_id', $user->id);
        }

        $demandes = $query
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderByDesc('created_at')
            ->get();

        return DemandeAchatResource::collection($demandes);
    }

    public function store(StoreDemandeAchatRequest $request): DemandeAchatResource
    {
        $this->authorize('creerDemandeAchat', DemandeAchat::class);

        $data = $request->validated();

        $demande = DB::transaction(function () use ($data, $request) {
            $demande = DemandeAchat::create([
                'demandeur_id' => $request->user()->id,
                'statut' => 'soumise',
                'motif' => $data['motif'] ?? null,
            ]);

            foreach ($data['lignes'] as $ligne) {
                $demande->lignes()->create($ligne);
            }

            return $demande;
        });

        return new DemandeAchatResource($demande->load(['demandeur', 'lignes.article']));
    }

    public function show(DemandeAchat $demandeAchat): DemandeAchatResource
    {
        return new DemandeAchatResource($demandeAchat->load(['demandeur', 'lignes.article']));
    }

    public function valider(Request $request, DemandeAchat $demandeAchat): DemandeAchatResource
    {
        $this->authorize('validerDemandeAchat', DemandeAchat::class);

        $this->demandeAchatService->valider($demandeAchat, $request->user());

        return new DemandeAchatResource($demandeAchat->fresh(['demandeur', 'lignes.article']));
    }

    public function refuser(Request $request, DemandeAchat $demandeAchat): DemandeAchatResource
    {
        $this->authorize('validerDemandeAchat', DemandeAchat::class);

        $data = $request->validate(['motif_refus' => ['required', 'string']]);

        $this->demandeAchatService->refuser($demandeAchat, $data['motif_refus']);

        return new DemandeAchatResource($demandeAchat->fresh(['demandeur', 'lignes.article']));
    }
}
