<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepartementResource;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DepartementController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return DepartementResource::collection(Departement::orderBy('nom')->get());
    }

    public function store(Request $request): DepartementResource
    {
        $this->authorize('gererParametresEntreprise', Departement::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'site_id' => ['nullable', 'exists:sites,id'],
            'departement_parent_id' => ['nullable', 'exists:departements,id'],
        ]);

        return new DepartementResource(Departement::create($data));
    }

    public function show(Departement $departement): DepartementResource
    {
        return new DepartementResource($departement);
    }

    public function update(Request $request, Departement $departement): DepartementResource
    {
        $this->authorize('gererParametresEntreprise', Departement::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'site_id' => ['nullable', 'exists:sites,id'],
            'departement_parent_id' => ['nullable', 'exists:departements,id'],
        ]);

        $departement->update($data);

        return new DepartementResource($departement);
    }

    public function destroy(Departement $departement): \Illuminate\Http\Response
    {
        $this->authorize('gererParametresEntreprise', Departement::class);

        $departement->delete();

        return response()->noContent();
    }
}
