<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompteBancaireResource;
use App\Models\CompteBancaire;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompteBancaireController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CompteBancaireResource::collection(CompteBancaire::orderBy('nom')->get());
    }

    public function store(Request $request): CompteBancaireResource
    {
        $this->authorize('gererCompta', CompteBancaire::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'banque' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:64'],
            'solde_initial' => ['nullable', 'numeric'],
        ]);

        return new CompteBancaireResource(CompteBancaire::create($data));
    }

    public function show(CompteBancaire $compteBancaire): CompteBancaireResource
    {
        return new CompteBancaireResource($compteBancaire);
    }

    public function update(Request $request, CompteBancaire $compteBancaire): CompteBancaireResource
    {
        $this->authorize('gererCompta', CompteBancaire::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'banque' => ['nullable', 'string', 'max:255'],
            'iban' => ['nullable', 'string', 'max:64'],
            'solde_initial' => ['nullable', 'numeric'],
        ]);

        $compteBancaire->update($data);

        return new CompteBancaireResource($compteBancaire);
    }

    public function destroy(CompteBancaire $compteBancaire): \Illuminate\Http\Response
    {
        $this->authorize('gererCompta', CompteBancaire::class);

        $compteBancaire->delete();

        return response()->noContent();
    }
}
