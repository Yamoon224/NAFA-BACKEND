<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExerciceComptableResource;
use App\Models\ExerciceComptable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExerciceComptableController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ExerciceComptableResource::collection(ExerciceComptable::orderByDesc('date_debut')->get());
    }

    public function store(Request $request): ExerciceComptableResource
    {
        $this->authorize('gererCompta', ExerciceComptable::class);

        $data = $request->validate([
            'libelle' => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after:date_debut'],
        ]);

        return new ExerciceComptableResource(ExerciceComptable::create($data + ['statut' => 'ouvert']));
    }

    public function show(ExerciceComptable $exerciceComptable): ExerciceComptableResource
    {
        return new ExerciceComptableResource($exerciceComptable);
    }

    public function cloturer(ExerciceComptable $exerciceComptable): ExerciceComptableResource
    {
        $this->authorize('gererCompta', ExerciceComptable::class);

        $exerciceComptable->update(['statut' => 'cloture']);

        return new ExerciceComptableResource($exerciceComptable);
    }
}
