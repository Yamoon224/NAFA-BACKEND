<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaxeResource;
use App\Models\Taxe;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaxeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TaxeResource::collection(Taxe::orderBy('nom')->get());
    }

    public function store(Request $request): TaxeResource
    {
        $this->authorize('gererCompta', Taxe::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'taux' => ['required', 'numeric', 'min:0', 'max:100'],
            'compte_comptable_id' => ['nullable', TenantExists::make('comptes_comptables')],
        ]);

        return new TaxeResource(Taxe::create($data));
    }

    public function show(Taxe $taxe): TaxeResource
    {
        return new TaxeResource($taxe);
    }

    public function update(Request $request, Taxe $taxe): TaxeResource
    {
        $this->authorize('gererCompta', Taxe::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'taux' => ['sometimes', 'required', 'numeric', 'min:0', 'max:100'],
            'compte_comptable_id' => ['nullable', TenantExists::make('comptes_comptables')],
        ]);

        $taxe->update($data);

        return new TaxeResource($taxe);
    }

    public function destroy(Taxe $taxe): \Illuminate\Http\Response
    {
        $this->authorize('gererCompta', Taxe::class);

        $taxe->delete();

        return response()->noContent();
    }
}
