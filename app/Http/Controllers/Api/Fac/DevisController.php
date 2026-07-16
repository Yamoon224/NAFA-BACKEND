<?php

namespace App\Http\Controllers\Api\Fac;

use App\Http\Controllers\Controller;
use App\Http\Requests\Fac\StoreDevisRequest;
use App\Http\Resources\DevisResource;
use App\Http\Resources\FactureResource;
use App\Models\Devis;
use App\Services\DevisService;
use App\Services\PdfGenerationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DevisController extends Controller
{
    public function __construct(
        private readonly DevisService $devisService,
        private readonly PdfGenerationService $pdfGenerationService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $devis = Devis::query()
            ->with('client')
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderByDesc('date_devis')
            ->get();

        return DevisResource::collection($devis);
    }

    public function store(StoreDevisRequest $request): DevisResource
    {
        $this->authorize('gererDevis', Devis::class);

        $data = $request->validated();

        $devis = $this->devisService->creer($request->user()->entreprise_id, $data, $data['lignes']);

        return new DevisResource($devis->load(['client', 'lignes']));
    }

    public function show(Devis $devis): DevisResource
    {
        return new DevisResource($devis->load(['client', 'lignes']));
    }

    public function accepter(Devis $devis): DevisResource
    {
        $this->authorize('gererDevis', Devis::class);

        $this->devisService->accepter($devis);

        return new DevisResource($devis->fresh(['client', 'lignes']));
    }

    public function refuser(Devis $devis): DevisResource
    {
        $this->authorize('gererDevis', Devis::class);

        $this->devisService->refuser($devis);

        return new DevisResource($devis->fresh(['client', 'lignes']));
    }

    public function convertirEnFacture(Devis $devis): FactureResource
    {
        $this->authorize('gererFactures', Devis::class);

        $facture = $this->devisService->convertirEnFacture($devis);

        return new FactureResource($facture->load(['client', 'lignes']));
    }

    public function telechargerPdf(Devis $devis): StreamedResponse
    {
        $devis = $this->pdfGenerationService->genererDevis($devis);

        $nomFichier = ($devis->numero ?? "brouillon-{$devis->id}").'.pdf';

        return Storage::disk('local')->download($devis->chemin_fichier, $nomFichier);
    }
}
