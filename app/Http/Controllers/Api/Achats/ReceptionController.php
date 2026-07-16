<?php

namespace App\Http\Controllers\Api\Achats;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReceptionResource;
use App\Models\Commande;
use App\Models\Reception;
use App\Services\ReceptionService;
use Illuminate\Http\Request;

class ReceptionController extends Controller
{
    public function __construct(private readonly ReceptionService $receptionService)
    {
    }

    public function store(Request $request, Commande $commande): ReceptionResource
    {
        $this->authorize('gererReceptions', Reception::class);

        $data = $request->validate([
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.commande_ligne_id' => ['required', 'integer'],
            'lignes.*.quantite_recue' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.conforme' => ['nullable', 'boolean'],
        ]);

        $reception = $this->receptionService->enregistrer($commande, $data['lignes'], $request->user());

        return new ReceptionResource($reception);
    }
}
