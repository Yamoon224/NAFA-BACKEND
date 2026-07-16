<?php

namespace App\Http\Controllers\Api\Fac;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ClientResource::collection(Client::orderBy('nom')->get());
    }

    public function store(Request $request): ClientResource
    {
        $this->authorize('gererClients', Client::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'identifiant_fiscal' => ['nullable', 'string', 'max:100'],
        ]);

        return new ClientResource(Client::create($data + ['statut' => 'actif']));
    }

    public function show(Client $client): ClientResource
    {
        return new ClientResource($client);
    }

    public function update(Request $request, Client $client): ClientResource
    {
        $this->authorize('gererClients', Client::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'identifiant_fiscal' => ['nullable', 'string', 'max:100'],
            'statut' => ['nullable', 'in:actif,inactif'],
        ]);

        $client->update($data);

        return new ClientResource($client);
    }

    public function destroy(Client $client): \Illuminate\Http\Response
    {
        $this->authorize('gererClients', Client::class);

        $client->delete();

        return response()->noContent();
    }
}
