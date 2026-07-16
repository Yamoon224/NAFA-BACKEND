<?php

namespace App\Http\Controllers\Api\Portail;

use App\Http\Controllers\Controller;
use App\Http\Resources\FactureResource;
use App\Models\Facture;
use App\Services\PdfGenerationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortailFactureController extends Controller
{
    public function __construct(private readonly PdfGenerationService $pdfGenerationService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $factures = Facture::where('client_id', $request->user()->client_id)
            ->with(['client', 'lignes'])
            ->orderByDesc('date_facture')
            ->paginate($request->query('par_page', 25));

        return FactureResource::collection($factures);
    }

    public function show(Request $request, Facture $facture): FactureResource
    {
        abort_unless($facture->client_id === $request->user()->client_id, 404);

        return new FactureResource($facture->load(['client', 'lignes', 'paiements']));
    }

    public function telechargerPdf(Request $request, Facture $facture): StreamedResponse
    {
        abort_unless($facture->client_id === $request->user()->client_id, 404);

        $facture = $this->pdfGenerationService->genererFacture($facture);

        return Storage::disk('local')->download($facture->chemin_fichier, ($facture->numero ?? "facture-{$facture->id}").'.pdf');
    }
}
