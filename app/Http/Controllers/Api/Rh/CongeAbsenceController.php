<?php

namespace App\Http\Controllers\Api\Rh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rh\StoreCongeAbsenceRequest;
use App\Http\Resources\CongeAbsenceResource;
use App\Models\CongeAbsence;
use App\Models\Employe;
use App\Services\CongeAbsenceService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CongeAbsenceController extends Controller
{
    public function __construct(
        private readonly CongeAbsenceService $congeAbsenceService,
        private readonly NotificationService $notificationService,
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = CongeAbsence::query()->with('employe');

        if ($user->can('rh.conges.voir')) {
            // RH / Admin entreprise : accès à toutes les demandes de l'entreprise.
        } elseif ($user->can('rh.conges.valider_manager')) {
            $query->whereHas('employe', fn ($q) => $q->where('manager_id', function ($sub) use ($user) {
                $sub->select('id')->from('employes')->where('user_id', $user->id)->limit(1);
            })->orWhere('user_id', $user->id));
        } else {
            $query->whereHas('employe', fn ($q) => $q->where('user_id', $user->id));
        }

        $conges = $query
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderByDesc('created_at')
            ->paginate($request->query('par_page', 25));

        return CongeAbsenceResource::collection($conges);
    }

    public function store(StoreCongeAbsenceRequest $request): CongeAbsenceResource
    {
        $this->authorize('create', CongeAbsence::class);

        $data = $request->validated();
        $user = $request->user();

        if (! $user->can('rh.employes.gerer')) {
            $employe = Employe::where('user_id', $user->id)->first();
            abort_if(
                $employe === null || $employe->id !== (int) $data['employe_id'],
                403,
                'Vous ne pouvez demander un congé que pour vous-même.'
            );
        }

        $conge = CongeAbsence::create($data + ['statut' => 'soumis']);
        $conge->load('employe.manager.user');

        if ($conge->employe->manager?->user !== null) {
            $this->notificationService->notifier(
                $conge->employe->manager->user,
                'conge_a_valider',
                'Nouvelle demande de congé à valider',
                "{$conge->employe->nomComplet()} a soumis une demande de congé.",
            );
        }

        return new CongeAbsenceResource($conge);
    }

    public function show(CongeAbsence $congeAbsence): CongeAbsenceResource
    {
        $this->authorize('view', $congeAbsence);

        return new CongeAbsenceResource($congeAbsence->load('employe'));
    }

    public function validerManager(Request $request, CongeAbsence $congeAbsence): CongeAbsenceResource
    {
        $this->authorize('validerManager', $congeAbsence);

        $this->congeAbsenceService->validerManager($congeAbsence, $request->user());

        return new CongeAbsenceResource($congeAbsence->fresh('employe'));
    }

    public function validerRh(Request $request, CongeAbsence $congeAbsence): CongeAbsenceResource
    {
        $this->authorize('validerRh', $congeAbsence);

        $this->congeAbsenceService->validerRh($congeAbsence, $request->user());

        return new CongeAbsenceResource($congeAbsence->fresh('employe'));
    }

    public function refuser(Request $request, CongeAbsence $congeAbsence): CongeAbsenceResource
    {
        $this->authorize('refuser', $congeAbsence);

        $data = $request->validate(['motif_refus' => ['required', 'string']]);

        $this->congeAbsenceService->refuser($congeAbsence, $data['motif_refus']);

        return new CongeAbsenceResource($congeAbsence->fresh('employe'));
    }
}
