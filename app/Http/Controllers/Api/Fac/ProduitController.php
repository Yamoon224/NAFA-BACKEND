<?php

namespace App\Http\Controllers\Api\Fac;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProduitResource;
use App\Models\Produit;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProduitController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ProduitResource::collection(Produit::orderBy('nom')->get());
    }

    public function store(Request $request): ProduitResource
    {
        $this->authorize('gererClients', Produit::class);

        $data = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unite' => ['nullable', 'string', 'max:50'],
            'prix_unitaire' => ['required', 'numeric', 'min:0'],
            'taxe_id' => ['nullable', TenantExists::make('taxes')],
        ]);

        return new ProduitResource(Produit::create($data));
    }

    public function show(Produit $produit): ProduitResource
    {
        return new ProduitResource($produit);
    }

    public function update(Request $request, Produit $produit): ProduitResource
    {
        $this->authorize('gererClients', Produit::class);

        $data = $request->validate([
            'reference' => ['sometimes', 'required', 'string', 'max:255'],
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unite' => ['nullable', 'string', 'max:50'],
            'prix_unitaire' => ['sometimes', 'required', 'numeric', 'min:0'],
            'taxe_id' => ['nullable', TenantExists::make('taxes')],
        ]);

        $produit->update($data);

        return new ProduitResource($produit);
    }

    public function destroy(Produit $produit): \Illuminate\Http\Response
    {
        $this->authorize('gererClients', Produit::class);

        $produit->delete();

        return response()->noContent();
    }
}
