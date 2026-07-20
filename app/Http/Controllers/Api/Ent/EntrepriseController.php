<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ent\StoreEntrepriseRequest;
use App\Http\Requests\Ent\UpdateEntrepriseRequest;
use App\Http\Resources\ActiviteResource;
use App\Http\Resources\EntrepriseResource;
use App\Models\Entreprise;
use App\Models\User;
use App\Services\ComptabiliteProvisioningService;
use App\Services\RoleProvisioningService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\PermissionRegistrar;

class EntrepriseController extends Controller
{
    public function __construct(
        private readonly RoleProvisioningService $roleProvisioningService,
        private readonly ComptabiliteProvisioningService $comptabiliteProvisioningService,
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Entreprise::class);

        return EntrepriseResource::collection(Entreprise::orderBy('raison_sociale')->get());
    }

    public function store(StoreEntrepriseRequest $request): EntrepriseResource
    {
        $this->authorize('create', Entreprise::class);

        $data = $request->validated();

        $entreprise = DB::transaction(function () use ($data) {
            $entreprise = Entreprise::create([
                ...collect($data)->only([
                    'raison_sociale', 'identifiant_legal', 'email', 'telephone', 'adresse',
                    'devise', 'langue', 'fuseau_horaire', 'modules_actifs', 'limite_employes',
                ])->toArray(),
                'statut' => 'actif',
            ]);

            $this->roleProvisioningService->provisionStandardRoles($entreprise);
            $this->comptabiliteProvisioningService->provisionner($entreprise);

            $admin = new User([
                'entreprise_id' => $entreprise->id,
                'name' => $data['admin_nom'],
                'email' => $data['admin_email'],
                'password' => $data['admin_password'],
                'actif' => true,
            ]);
            $admin->save();

            $registrar = app(PermissionRegistrar::class);
            $previousTeamId = $registrar->getPermissionsTeamId();
            $registrar->setPermissionsTeamId($entreprise->id);
            $admin->assignRole('admin-entreprise');
            $registrar->setPermissionsTeamId($previousTeamId);

            return $entreprise;
        });

        return new EntrepriseResource($entreprise);
    }

    public function show(Entreprise $entreprise): EntrepriseResource
    {
        $this->authorize('view', $entreprise);

        return new EntrepriseResource($entreprise);
    }

    public function update(UpdateEntrepriseRequest $request, Entreprise $entreprise): EntrepriseResource
    {
        $this->authorize('update', $entreprise);

        $entreprise->update($request->validated());

        return new EntrepriseResource($entreprise);
    }

    public function suspendre(Entreprise $entreprise): EntrepriseResource
    {
        $this->authorize('update', $entreprise);

        $entreprise->update(['statut' => 'suspendu']);

        return new EntrepriseResource($entreprise);
    }

    public function reactiver(Entreprise $entreprise): EntrepriseResource
    {
        $this->authorize('update', $entreprise);

        $entreprise->update(['statut' => 'actif']);

        return new EntrepriseResource($entreprise);
    }

    public function cloturer(Entreprise $entreprise): EntrepriseResource
    {
        $this->authorize('delete', $entreprise);

        $entreprise->update(['statut' => 'cloture']);

        return new EntrepriseResource($entreprise);
    }

    public function activites(Entreprise $entreprise): AnonymousResourceCollection
    {
        $this->authorize('view', $entreprise);

        $activites = Activity::where('entreprise_id', $entreprise->id)
            ->with('causer')
            ->latest()
            ->limit(100)
            ->get();

        return ActiviteResource::collection($activites);
    }
}
