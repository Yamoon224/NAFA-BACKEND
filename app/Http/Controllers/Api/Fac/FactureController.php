<?php

namespace App\Http\Controllers\Api\Fac;

use App\Http\Controllers\Controller;
use App\Http\Requests\Fac\StoreFactureRequest;
use App\Http\Resources\FactureResource;
use App\Http\Resources\PaiementResource;
use App\Models\Facture;
use App\Services\FactureService;
use App\Services\PdfGenerationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FactureController extends Controller
{
    public function __construct(
        private readonly FactureService $factureService,
        private readonly PdfGenerationService $pdfGenerationService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $factures = Facture::query()
            ->with('client')
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->when($request->query('client_id'), fn ($q, $id) => $q->where('client_id', $id))
            ->orderByDesc('date_facture')
            ->paginate($request->query('par_page', 25));

        return FactureResource::collection($factures);
    }

    public function store(StoreFactureRequest $request): FactureResource
    {
        $this->authorize('gererFactures', Facture::class);

        $data = $request->validated();

        $facture = $this->factureService->creer($request->user()->entreprise_id, $data, $data['lignes']);

        return new FactureResource($facture->load(['client', 'lignes']));
    }

    public function show(Facture $facture): FactureResource
    {
        return new FactureResource($facture->load(['client', 'lignes', 'paiements']));
    }

    public function update(StoreFactureRequest $request, Facture $facture): FactureResource
    {
        $this->authorize('gererFactures', Facture::class);

        $data = $request->validated();

        $facture = $this->factureService->modifier($facture, $data, $data['lignes'] ?? null);

        return new FactureResource($facture->load(['client', 'lignes']));
    }

    public function valider(Facture $facture): FactureResource
    {
        $this->authorize('gererFactures', Facture::class);

        $facture = $this->factureService->valider($facture);

        return new FactureResource($facture->load(['client', 'lignes']));
    }

    public function emettreAvoir(Request $request, Facture $facture): FactureResource
    {
        $this->authorize('gererFactures', Facture::class);

        $data = $request->validate(['motif' => ['nullable', 'string', 'max:255']]);

        $avoir = $this->factureService->emettreAvoir($facture, $data['motif'] ?? null);

        return new FactureResource($avoir->load(['client', 'lignes']));
    }

    public function enregistrerPaiement(Request $request, Facture $facture): PaiementResource
    {
        $this->authorize('gererPaiements', Facture::class);

        $data = $request->validate([
            'montant' => ['required', 'numeric', 'min:0.01'],
            'mode_paiement' => ['required', 'in:especes,virement,cheque,mobile_money,carte,autre'],
            'date_paiement' => ['nullable', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $paiement = $this->factureService->enregistrerPaiement($facture, [
            'montant' => $data['montant'],
            'mode_paiement' => $data['mode_paiement'],
            'date_paiement' => $data['date_paiement'] ?? now(),
            'reference' => $data['reference'] ?? null,
        ]);

        return new PaiementResource($paiement);
    }

    public function telechargerPdf(Facture $facture): StreamedResponse
    {
        $facture = $this->pdfGenerationService->genererFacture($facture);

        $nomFichier = ($facture->numero ?? "brouillon-{$facture->id}").'.pdf';

        return Storage::disk('local')->download($facture->chemin_fichier, $nomFichier);
    }
}
