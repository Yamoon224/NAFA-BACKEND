<?php

namespace App\Http\Controllers\Api\Rpt;

use App\Http\Controllers\Controller;
use App\Services\ReportingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportingController extends Controller
{
    public function __construct(private readonly ReportingService $reportingService)
    {
    }

    public function rh(Request $request): JsonResponse
    {
        abort_unless($this->reportingService->peutVoirRh($request->user()), 403);

        return response()->json(['data' => $this->reportingService->donneesRh()]);
    }

    public function finance(Request $request): JsonResponse
    {
        abort_unless($this->reportingService->peutVoirFinance($request->user()), 403);

        return response()->json(['data' => $this->reportingService->donneesFinance()]);
    }

    public function achats(Request $request): JsonResponse
    {
        abort_unless($this->reportingService->peutVoirAchats($request->user()), 403);

        return response()->json(['data' => $this->reportingService->donneesAchats()]);
    }

    public function support(Request $request): JsonResponse
    {
        abort_unless($this->reportingService->peutVoirSupport($request->user()), 403);

        return response()->json(['data' => $this->reportingService->donneesSupport()]);
    }

    /**
     * Rapport PDF consolidé : chaque section n'apparaît que si l'utilisateur
     * dispose de la permission correspondante (mêmes règles que les
     * endpoints JSON ci-dessus, portées par ReportingService).
     */
    public function pdf(Request $request): Response
    {
        $user = $request->user();

        $pdf = Pdf::loadView('pdf.rapport', [
            'entreprise' => $user->entreprise,
            'sections' => $this->reportingService->sectionsAccessibles($user),
        ]);

        return $pdf->stream('rapport-'.now()->format('Y-m-d').'.pdf');
    }
}
