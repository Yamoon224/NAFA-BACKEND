<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Http\Resources\EcritureResource;
use App\Models\Ecriture;
use App\Services\EcritureComptableService;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EcritureController extends Controller
{
    public function __construct(private readonly EcritureComptableService $ecritureComptableService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('gererCompta', Ecriture::class);

        $ecritures = Ecriture::query()
            ->with(['journal', 'lignes'])
            ->when($request->query('journal_id'), fn ($q, $id) => $q->where('journal_id', $id))
            ->when($request->query('exercice_comptable_id'), fn ($q, $id) => $q->where('exercice_comptable_id', $id))
            ->orderByDesc('date_ecriture')
            ->paginate($request->query('par_page', 25));

        return EcritureResource::collection($ecritures);
    }

    public function store(Request $request): EcritureResource
    {
        $this->authorize('saisirEcriture', Ecriture::class);

        $data = $request->validate([
            'exercice_comptable_id' => ['required', TenantExists::make('exercices_comptables')],
            'journal_id' => ['required', TenantExists::make('journaux')],
            'numero_piece' => ['nullable', 'string', 'max:255'],
            'date_ecriture' => ['required', 'date'],
            'libelle' => ['required', 'string', 'max:255'],
            'lignes' => ['required', 'array', 'min:2'],
            'lignes.*.compte_comptable_id' => ['required', TenantExists::make('comptes_comptables')],
            'lignes.*.libelle' => ['nullable', 'string', 'max:255'],
            'lignes.*.debit' => ['required', 'numeric', 'min:0'],
            'lignes.*.credit' => ['required', 'numeric', 'min:0'],
        ]);

        $ecriture = $this->ecritureComptableService->creer(
            [
                'entreprise_id' => $request->user()->entreprise_id,
                'exercice_comptable_id' => $data['exercice_comptable_id'],
                'journal_id' => $data['journal_id'],
                'numero_piece' => $data['numero_piece'] ?? null,
                'date_ecriture' => $data['date_ecriture'],
                'libelle' => $data['libelle'],
                'cree_par_id' => $request->user()->id,
            ],
            $data['lignes'],
        );

        return new EcritureResource($ecriture->load(['journal', 'lignes.compteComptable']));
    }

    public function show(Ecriture $ecriture): EcritureResource
    {
        $this->authorize('gererCompta', Ecriture::class);

        return new EcritureResource($ecriture->load(['journal', 'lignes.compteComptable']));
    }
}
