<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Http\Resources\SiteResource;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SiteController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return SiteResource::collection(Site::orderBy('nom')->get());
    }

    public function store(Request $request): SiteResource
    {
        $this->authorize('gererParametresEntreprise', Site::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'adresse' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'rayon_metres' => ['nullable', 'integer', 'min:0'],
        ]);

        return new SiteResource(Site::create($data));
    }

    public function show(Site $site): SiteResource
    {
        return new SiteResource($site);
    }

    public function update(Request $request, Site $site): SiteResource
    {
        $this->authorize('gererParametresEntreprise', Site::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'adresse' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'rayon_metres' => ['nullable', 'integer', 'min:0'],
        ]);

        $site->update($data);

        return new SiteResource($site);
    }

    public function destroy(Site $site): \Illuminate\Http\Response
    {
        $this->authorize('gererParametresEntreprise', Site::class);

        $site->delete();

        return response()->noContent();
    }
}
