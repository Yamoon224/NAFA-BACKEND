<?php

namespace App\Http\Controllers\Api\Rh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rh\StoreContratRequest;
use App\Http\Requests\Rh\UpdateContratRequest;
use App\Http\Resources\ContratResource;
use App\Models\Contrat;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContratController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Contrat::class);

        $contrats = Contrat::query()
            ->when(request('employe_id'), fn ($q, $id) => $q->where('employe_id', $id))
            ->orderByDesc('date_debut')
            ->get();

        return ContratResource::collection($contrats);
    }

    public function store(StoreContratRequest $request): ContratResource
    {
        $this->authorize('create', Contrat::class);

        $contrat = Contrat::create($request->validated() + ['statut' => 'actif']);

        return new ContratResource($contrat);
    }

    public function show(Contrat $contrat): ContratResource
    {
        $this->authorize('view', $contrat);

        return new ContratResource($contrat);
    }

    public function update(UpdateContratRequest $request, Contrat $contrat): ContratResource
    {
        $this->authorize('update', $contrat);

        $contrat->update($request->validated());

        return new ContratResource($contrat);
    }

    public function destroy(Contrat $contrat): \Illuminate\Http\Response
    {
        $this->authorize('delete', $contrat);

        $contrat->delete();

        return response()->noContent();
    }
}
