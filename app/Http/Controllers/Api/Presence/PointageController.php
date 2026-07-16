<?php

namespace App\Http\Controllers\Api\Presence;

use App\Http\Controllers\Controller;
use App\Http\Requests\Presence\StorePointageRequest;
use App\Http\Resources\PointageResource;
use App\Models\Employe;
use App\Models\Pointage;
use App\Services\PointageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PointageController extends Controller
{
    public function __construct(private readonly PointageService $pointageService)
    {
    }

    public function pointer(StorePointageRequest $request): PointageResource
    {
        $employe = Employe::where('user_id', $request->user()->id)->first();

        abort_if($employe === null, 422, "Aucun dossier employé n'est associé à cet utilisateur.");

        $pointage = $this->pointageService->enregistrer($employe, $request->validated());

        return new PointageResource($pointage);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Pointage::query()->with('employe');

        if (! $user->can('rh.employes.gerer') && ! $user->can('presence.voir_equipe')) {
            $employe = Employe::where('user_id', $user->id)->first();
            $query->where('employe_id', $employe?->id ?? 0);
        } elseif ($user->can('presence.voir_equipe') && ! $user->can('rh.employes.gerer')) {
            $query->whereHas('employe', fn ($q) => $q->where('manager_id', function ($sub) use ($user) {
                $sub->select('id')->from('employes')->where('user_id', $user->id)->limit(1);
            })->orWhere('user_id', $user->id));
        }

        $pointages = $query
            ->when($request->query('employe_id'), fn ($q, $id) => $q->where('employe_id', $id))
            ->when($request->query('depuis'), fn ($q, $date) => $q->where('horodatage', '>=', $date))
            ->when($request->query('jusqua'), fn ($q, $date) => $q->where('horodatage', '<=', $date))
            ->orderByDesc('horodatage')
            ->paginate($request->query('par_page', 50));

        return PointageResource::collection($pointages);
    }

    public function corriger(Request $request, Pointage $pointage): PointageResource
    {
        abort_unless(
            $request->user()->can('presence.gerer_regles') || $request->user()->can('rh.employes.gerer'),
            403
        );

        $data = $request->validate([
            'horodatage' => ['required', 'date'],
            'justification' => ['required', 'string'],
        ]);

        $pointage->update([
            'horodatage' => $data['horodatage'],
            'justification' => $data['justification'],
            'corrige_manuellement' => true,
        ]);

        return new PointageResource($pointage);
    }

    public function tableauTempsReel(Request $request): \Illuminate\Http\JsonResponse
    {
        abort_unless(
            $request->user()->can('presence.voir_equipe') || $request->user()->can('rh.employes.gerer'),
            403
        );

        $aujourdhui = now()->toDateString();

        $employes = Employe::query()
            ->where('statut', 'actif')
            ->with([
                'pointages' => fn ($q) => $q->whereDate('horodatage', $aujourdhui)->orderByDesc('horodatage'),
                'congesAbsences' => fn ($q) => $q->where('statut', 'valide_rh')
                    ->where('date_debut', '<=', $aujourdhui)
                    ->where('date_fin', '>=', $aujourdhui),
            ])
            ->get()
            ->map(function (Employe $employe) {
                if ($employe->congesAbsences->isNotEmpty()) {
                    $statut = 'en_conge';
                } else {
                    $dernier = $employe->pointages->first();
                    $statut = match (true) {
                        $dernier === null => 'absent',
                        $dernier->type === 'entree' => 'present',
                        default => 'sorti',
                    };
                }

                return [
                    'employe_id' => $employe->id,
                    'nom_complet' => $employe->nomComplet(),
                    'statut' => $statut,
                    'dernier_pointage' => $employe->pointages->first()?->horodatage,
                ];
            });

        return response()->json(['data' => $employes]);
    }
}
