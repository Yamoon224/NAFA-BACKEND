<?php

namespace App\Http\Controllers\Api\Sup;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleConnaissanceResource;
use App\Models\ArticleConnaissance;
use App\Support\TenantExists;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleConnaissanceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ArticleConnaissanceResource::collection(ArticleConnaissance::orderBy('titre')->get());
    }

    public function store(Request $request): ArticleConnaissanceResource
    {
        $this->authorize('gererTickets', ArticleConnaissance::class);

        $data = $request->validate([
            'categorie_id' => ['nullable', TenantExists::make('categories_ticket')],
            'titre' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string'],
        ]);

        return new ArticleConnaissanceResource(ArticleConnaissance::create($data));
    }

    public function update(Request $request, ArticleConnaissance $articleConnaissance): ArticleConnaissanceResource
    {
        $this->authorize('gererTickets', ArticleConnaissance::class);

        $data = $request->validate([
            'categorie_id' => ['nullable', TenantExists::make('categories_ticket')],
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'contenu' => ['sometimes', 'required', 'string'],
        ]);

        $articleConnaissance->update($data);

        return new ArticleConnaissanceResource($articleConnaissance);
    }

    public function destroy(ArticleConnaissance $articleConnaissance): \Illuminate\Http\Response
    {
        $this->authorize('gererTickets', ArticleConnaissance::class);

        $articleConnaissance->delete();

        return response()->noContent();
    }
}
