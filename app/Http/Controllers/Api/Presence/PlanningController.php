<?php

namespace App\Http\Controllers\Api\Presence;

use App\Http\Controllers\Controller;
use App\Http\Requests\Presence\StorePlanningRequest;
use App\Http\Resources\PlanningResource;
use App\Models\Planning;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlanningController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $plannings = Planning::query()
            ->with('regleHoraire')
            ->when($request->query('employe_id'), fn ($q, $id) => $q->where('employe_id', $id))
            ->orderByDesc('date_debut')
            ->get();

        return PlanningResource::collection($plannings);
    }

    public function store(StorePlanningRequest $request): PlanningResource
    {
        $this->authorize('gererRegleHoraire', Planning::class);

        $planning = Planning::create($request->validated());

        return new PlanningResource($planning->load('regleHoraire'));
    }

    public function show(Planning $planning): PlanningResource
    {
        return new PlanningResource($planning->load('regleHoraire'));
    }

    public function update(StorePlanningRequest $request, Planning $planning): PlanningResource
    {
        $this->authorize('gererRegleHoraire', Planning::class);

        $planning->update($request->validated());

        return new PlanningResource($planning->load('regleHoraire'));
    }

    public function destroy(Planning $planning): \Illuminate\Http\Response
    {
        $this->authorize('gererRegleHoraire', Planning::class);

        $planning->delete();

        return response()->noContent();
    }
}
