<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompteComptableResource;
use App\Models\CompteComptable;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompteComptableController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CompteComptableResource::collection(CompteComptable::orderBy('numero')->get());
    }

    public function store(Request $request): CompteComptableResource
    {
        $this->authorize('gererCompta', CompteComptable::class);

        $data = $request->validate([
            'numero' => ['required', 'string', 'max:20'],
            'libelle' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:actif,passif,charge,produit,tresorerie'],
            'compte_parent_id' => ['nullable', TenantExists::make('comptes_comptables')],
        ]);

        return new CompteComptableResource(CompteComptable::create($data));
    }

    public function show(CompteComptable $compteComptable): CompteComptableResource
    {
        return new CompteComptableResource($compteComptable);
    }

    public function update(Request $request, CompteComptable $compteComptable): CompteComptableResource
    {
        $this->authorize('gererCompta', CompteComptable::class);

        $data = $request->validate([
            'numero' => ['sometimes', 'required', 'string', 'max:20'],
            'libelle' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'in:actif,passif,charge,produit,tresorerie'],
            'compte_parent_id' => ['nullable', TenantExists::make('comptes_comptables')],
        ]);

        $compteComptable->update($data);

        return new CompteComptableResource($compteComptable);
    }

    public function destroy(CompteComptable $compteComptable): \Illuminate\Http\Response
    {
        $this->authorize('gererCompta', CompteComptable::class);

        $compteComptable->delete();

        return response()->noContent();
    }
}
