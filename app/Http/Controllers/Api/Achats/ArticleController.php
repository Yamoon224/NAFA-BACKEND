<?php

namespace App\Http\Controllers\Api\Achats;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ArticleResource::collection(Article::orderBy('nom')->get());
    }

    public function store(Request $request): ArticleResource
    {
        $this->authorize('gererFournisseurs', Article::class);

        $data = $request->validate([
            'reference' => ['required', 'string', 'max:255'],
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unite' => ['nullable', 'string', 'max:50'],
            'prix_achat' => ['required', 'numeric', 'min:0'],
            'seuil_reapprovisionnement' => ['nullable', 'numeric', 'min:0'],
        ]);

        return new ArticleResource(Article::create($data));
    }

    public function show(Article $article): ArticleResource
    {
        return new ArticleResource($article);
    }

    public function update(Request $request, Article $article): ArticleResource
    {
        $this->authorize('gererFournisseurs', Article::class);

        $data = $request->validate([
            'reference' => ['sometimes', 'required', 'string', 'max:255'],
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unite' => ['nullable', 'string', 'max:50'],
            'prix_achat' => ['sometimes', 'required', 'numeric', 'min:0'],
            'seuil_reapprovisionnement' => ['nullable', 'numeric', 'min:0'],
        ]);

        $article->update($data);

        return new ArticleResource($article);
    }

    public function destroy(Article $article): \Illuminate\Http\Response
    {
        $this->authorize('gererFournisseurs', Article::class);

        $article->delete();

        return response()->noContent();
    }

    public function alertes(): AnonymousResourceCollection
    {
        $articles = Article::query()
            ->whereNotNull('seuil_reapprovisionnement')
            ->whereColumn('stock_actuel', '<', 'seuil_reapprovisionnement')
            ->orderBy('nom')
            ->get();

        return ArticleResource::collection($articles);
    }
}
