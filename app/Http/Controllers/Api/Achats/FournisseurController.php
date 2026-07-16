<?php

namespace App\Http\Controllers\Api\Achats;

use App\Http\Controllers\Controller;
use App\Http\Resources\FournisseurResource;
use App\Http\Resources\UserResource;
use App\Models\Fournisseur;
use App\Models\User;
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

    /**
     * Ouvre un accès au portail (§3, acteur « Client / Fournisseur ») pour
     * ce fournisseur : crée un compte utilisateur sans rôle interne, scopé
     * uniquement sur ses propres commandes via fournisseur_id.
     */
    public function creerAccesPortail(Request $request, Fournisseur $fournisseur): UserResource
    {
        $this->authorize('gererFournisseurs', Fournisseur::class);

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = new User([
            'entreprise_id' => $fournisseur->entreprise_id,
            'fournisseur_id' => $fournisseur->id,
            'name' => $fournisseur->nom,
            'email' => $data['email'],
            'password' => $data['password'],
            'actif' => true,
        ]);
        $user->save();

        return new UserResource($user);
    }
}
