<?php

namespace App\Http\Controllers\Api\Cpt;

use App\Http\Controllers\Controller;
use App\Http\Resources\JournalResource;
use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JournalController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return JournalResource::collection(Journal::orderBy('code')->get());
    }

    public function store(Request $request): JournalResource
    {
        $this->authorize('gererCompta', Journal::class);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:10'],
            'libelle' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:achats,ventes,banque,caisse,operations_diverses'],
        ]);

        return new JournalResource(Journal::create($data));
    }

    public function show(Journal $journal): JournalResource
    {
        return new JournalResource($journal);
    }

    public function update(Request $request, Journal $journal): JournalResource
    {
        $this->authorize('gererCompta', Journal::class);

        $data = $request->validate([
            'code' => ['sometimes', 'required', 'string', 'max:10'],
            'libelle' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'in:achats,ventes,banque,caisse,operations_diverses'],
        ]);

        $journal->update($data);

        return new JournalResource($journal);
    }

    public function destroy(Journal $journal): \Illuminate\Http\Response
    {
        $this->authorize('gererCompta', Journal::class);

        $journal->delete();

        return response()->noContent();
    }
}
