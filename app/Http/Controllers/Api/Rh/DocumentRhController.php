<?php

namespace App\Http\Controllers\Api\Rh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rh\StoreDocumentRhRequest;
use App\Http\Resources\DocumentRhResource;
use App\Models\DocumentRh;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class DocumentRhController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $employeId = $request->query('employe_id');

        abort_unless(
            $user->can('rh.documents.gerer') || Employe::where('id', $employeId)->where('user_id', $user->id)->exists(),
            403
        );

        $documents = DocumentRh::query()
            ->when($employeId, fn ($q, $id) => $q->where('employe_id', $id))
            ->orderByDesc('created_at')
            ->get();

        return DocumentRhResource::collection($documents);
    }

    public function store(StoreDocumentRhRequest $request): DocumentRhResource
    {
        abort_unless($request->user()->can('rh.documents.gerer'), 403);

        $data = $request->validated();
        $entrepriseId = $request->user()->entreprise_id;

        $chemin = $request->file('fichier')->store("entreprises/{$entrepriseId}/documents-rh/{$data['employe_id']}", 'local');

        $document = DocumentRh::create([
            'employe_id' => $data['employe_id'],
            'type' => $data['type'],
            'titre' => $data['titre'],
            'chemin_fichier' => $chemin,
            'genere_le' => now(),
        ]);

        return new DocumentRhResource($document);
    }

    public function destroy(Request $request, DocumentRh $documentRh): \Illuminate\Http\Response
    {
        abort_unless($request->user()->can('rh.documents.gerer'), 403);

        Storage::disk('local')->delete($documentRh->chemin_fichier);
        $documentRh->delete();

        return response()->noContent();
    }
}
