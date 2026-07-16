<?php

namespace App\Http\Controllers\Api\Presence;

use App\Http\Controllers\Controller;
use App\Http\Requests\Presence\StoreRegleHoraireRequest;
use App\Http\Resources\RegleHoraireResource;
use App\Models\RegleHoraire;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RegleHoraireController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return RegleHoraireResource::collection(RegleHoraire::orderBy('nom')->get());
    }

    public function store(StoreRegleHoraireRequest $request): RegleHoraireResource
    {
        $this->authorize('gererRegleHoraire', RegleHoraire::class);

        return new RegleHoraireResource(RegleHoraire::create($request->validated()));
    }

    public function show(RegleHoraire $regleHoraire): RegleHoraireResource
    {
        return new RegleHoraireResource($regleHoraire);
    }

    public function update(StoreRegleHoraireRequest $request, RegleHoraire $regleHoraire): RegleHoraireResource
    {
        $this->authorize('gererRegleHoraire', RegleHoraire::class);

        $regleHoraire->update($request->validated());

        return new RegleHoraireResource($regleHoraire);
    }

    public function destroy(RegleHoraire $regleHoraire): \Illuminate\Http\Response
    {
        $this->authorize('gererRegleHoraire', RegleHoraire::class);

        $regleHoraire->delete();

        return response()->noContent();
    }
}
