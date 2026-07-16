<?php

namespace App\Http\Controllers\Api\Presence;

use App\Http\Controllers\Controller;
use App\Http\Resources\FeuilleDeTempsResource;
use App\Models\Employe;
use App\Models\FeuilleDeTemps;
use App\Services\FeuilleDeTempsService;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FeuilleDeTempsController extends Controller
{
    public function __construct(private readonly FeuilleDeTempsService $feuilleDeTempsService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = FeuilleDeTemps::query()->with('employe');

        if (! $user->can('rh.employes.gerer') && ! $user->can('presence.voir_equipe')) {
            $employe = Employe::where('user_id', $user->id)->first();
            $query->where('employe_id', $employe?->id ?? 0);
        } elseif ($user->can('presence.voir_equipe') && ! $user->can('rh.employes.gerer')) {
            $query->whereHas('employe', fn ($q) => $q->where('manager_id', function ($sub) use ($user) {
                $sub->select('id')->from('employes')->where('user_id', $user->id)->limit(1);
            })->orWhere('user_id', $user->id));
        }

        $feuilles = $query
            ->when($request->query('periode'), fn ($q, $periode) => $q->where('periode', $periode))
            ->orderByDesc('periode')
            ->get();

        return FeuilleDeTempsResource::collection($feuilles);
    }

    public function generer(Request $request): FeuilleDeTempsResource
    {
        abort_unless(
            $request->user()->can('presence.voir_equipe') || $request->user()->can('rh.employes.gerer'),
            403
        );

        $data = $request->validate([
            'employe_id' => ['required', TenantExists::make('employes')],
            'periode' => ['required', 'date_format:Y-m'],
        ]);

        $employe = Employe::findOrFail($data['employe_id']);
        $feuille = $this->feuilleDeTempsService->genererPourPeriode($employe, $data['periode']);

        return new FeuilleDeTempsResource($feuille->load('employe'));
    }

    public function valider(Request $request, FeuilleDeTemps $feuilleDeTemps): FeuilleDeTempsResource
    {
        abort_unless($request->user()->can('presence.valider_feuilles'), 403);

        $feuilleDeTemps->update([
            'statut' => 'validee',
            'valide_par_id' => $request->user()->id,
            'valide_le' => now(),
        ]);

        return new FeuilleDeTempsResource($feuilleDeTemps->load('employe'));
    }
}
