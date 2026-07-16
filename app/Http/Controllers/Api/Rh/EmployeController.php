<?php

namespace App\Http\Controllers\Api\Rh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rh\StoreEmployeRequest;
use App\Http\Requests\Rh\UpdateEmployeRequest;
use App\Http\Resources\EmployeResource;
use App\Models\Employe;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EmployeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Employe::class);

        $employes = Employe::query()
            ->with(['site', 'departement', 'poste'])
            ->when(request('departement_id'), fn ($q, $id) => $q->where('departement_id', $id))
            ->when(request('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->when(request('recherche'), function ($q, $recherche) {
                $q->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('matricule', 'like', "%{$recherche}%");
                });
            })
            ->orderBy('nom')
            ->paginate(request('par_page', 25));

        return EmployeResource::collection($employes);
    }

    public function store(StoreEmployeRequest $request): EmployeResource
    {
        $this->authorize('create', Employe::class);

        $employe = Employe::create($request->validated());

        return new EmployeResource($employe->load(['site', 'departement', 'poste']));
    }

    public function show(Employe $employe): EmployeResource
    {
        $this->authorize('view', $employe);

        return new EmployeResource($employe->load(['site', 'departement', 'poste', 'contratActif']));
    }

    public function update(UpdateEmployeRequest $request, Employe $employe): EmployeResource
    {
        $this->authorize('update', $employe);

        $employe->update($request->validated());

        return new EmployeResource($employe->load(['site', 'departement', 'poste']));
    }

    public function destroy(Employe $employe): \Illuminate\Http\Response
    {
        $this->authorize('delete', $employe);

        $employe->delete();

        return response()->noContent();
    }
}
