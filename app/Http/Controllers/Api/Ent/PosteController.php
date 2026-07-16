<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Http\Resources\PosteResource;
use App\Models\Poste;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PosteController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PosteResource::collection(Poste::orderBy('nom')->get());
    }

    public function store(Request $request): PosteResource
    {
        $this->authorize('gererParametresEntreprise', Poste::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'departement_id' => ['nullable', TenantExists::make('departements')],
        ]);

        return new PosteResource(Poste::create($data));
    }

    public function show(Poste $poste): PosteResource
    {
        return new PosteResource($poste);
    }

    public function update(Request $request, Poste $poste): PosteResource
    {
        $this->authorize('gererParametresEntreprise', Poste::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'departement_id' => ['nullable', TenantExists::make('departements')],
        ]);

        $poste->update($data);

        return new PosteResource($poste);
    }

    public function destroy(Poste $poste): \Illuminate\Http\Response
    {
        $this->authorize('gererParametresEntreprise', Poste::class);

        $poste->delete();

        return response()->noContent();
    }
}
