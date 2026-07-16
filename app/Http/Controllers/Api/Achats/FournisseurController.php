<?php

namespace App\Http\Controllers\Api\Achats;

use App\Http\Controllers\Controller;
use App\Http\Resources\FournisseurResource;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FournisseurController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return FournisseurResource::collection(Fournisseur::orderBy('nom')->get());
    }

    public function store(Request $request): FournisseurResource
    {
        $this->authorize('gererFournisseurs', Fournisseur::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'identifiant_fiscal' => ['nullable', 'string', 'max:100'],
        ]);

        return new FournisseurResource(Fournisseur::create($data + ['statut' => 'actif']));
    }

    public function show(Fournisseur $fournisseur): FournisseurResource
    {
        return new FournisseurResource($fournisseur);
    }

    public function update(Request $request, Fournisseur $fournisseur): FournisseurResource
    {
        $this->authorize('gererFournisseurs', Fournisseur::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'identifiant_fiscal' => ['nullable', 'string', 'max:100'],
            'statut' => ['nullable', 'in:actif,inactif'],
        ]);

        $fournisseur->update($data);

        return new FournisseurResource($fournisseur);
    }

    public function destroy(Fournisseur $fournisseur): \Illuminate\Http\Response
    {
        $this->authorize('gererFournisseurs', Fournisseur::class);

        $fournisseur->delete();

        return response()->noContent();
    }
}
