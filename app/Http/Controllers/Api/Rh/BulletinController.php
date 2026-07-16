<?php

namespace App\Http\Controllers\Api\Rh;

use App\Http\Controllers\Controller;
use App\Http\Resources\BulletinResource;
use App\Models\Bulletin;
use App\Models\ElementPaie;
use App\Models\Employe;
use App\Services\PdfGenerationService;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BulletinController extends Controller
{
    public function __construct(private readonly PdfGenerationService $pdfGenerationService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $employeId = $request->query('employe_id');

        abort_unless(
            $user->can('rh.employes.gerer') || Employe::where('id', $employeId)->where('user_id', $user->id)->exists(),
            403
        );

        $bulletins = Bulletin::query()
            ->when($employeId, fn ($q, $id) => $q->where('employe_id', $id))
            ->orderByDesc('periode')
            ->get();

        return BulletinResource::collection($bulletins);
    }

    public function genererPourPeriode(Request $request): BulletinResource
    {
        abort_unless($request->user()->can('rh.employes.gerer'), 403);

        $data = $request->validate([
            'employe_id' => ['required', TenantExists::make('employes')],
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        $elements = ElementPaie::where('employe_id', $data['employe_id'])
            ->where('periode', $data['periode'])
            ->get();

        $salaireBase = (float) $elements->where('type', 'salaire_base')->sum('montant');
        $totalPrimes = (float) $elements->where('type', 'prime')->sum('montant');
        $totalRetenues = (float) $elements->where('type', 'retenue')->sum('montant');
        $salaireBrut = $salaireBase + $totalPrimes;

        $bulletin = Bulletin::updateOrCreate(
            ['employe_id' => $data['employe_id'], 'periode' => $data['periode']],
            [
                'salaire_brut' => $salaireBrut,
                'total_primes' => $totalPrimes,
                'total_retenues' => $totalRetenues,
                'salaire_net' => $salaireBrut - $totalRetenues,
                'genere_le' => now(),
            ]
        );

        return new BulletinResource($bulletin);
    }

    public function telechargerPdf(Request $request, Bulletin $bulletin): StreamedResponse
    {
        $user = $request->user();

        abort_unless(
            $user->can('rh.employes.gerer') || $bulletin->employe->user_id === $user->id,
            403
        );

        $bulletin = $this->pdfGenerationService->genererBulletin($bulletin);

        return Storage::disk('local')->download($bulletin->chemin_fichier, "bulletin-{$bulletin->periode}.pdf");
    }
}
