<?php

namespace App\Http\Controllers\Api\Rh;

use App\Http\Controllers\Controller;
use App\Http\Requests\Rh\StoreElementPaieRequest;
use App\Http\Resources\ElementPaieResource;
use App\Models\ElementPaie;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ElementPaieController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless($request->user()->can('rh.employes.gerer'), 403);

        $elements = ElementPaie::query()
            ->when($request->query('employe_id'), fn ($q, $id) => $q->where('employe_id', $id))
            ->when($request->query('periode'), fn ($q, $periode) => $q->where('periode', $periode))
            ->orderByDesc('periode')
            ->get();

        return ElementPaieResource::collection($elements);
    }

    public function store(StoreElementPaieRequest $request): ElementPaieResource
    {
        abort_unless($request->user()->can('rh.employes.gerer'), 403);

        return new ElementPaieResource(ElementPaie::create($request->validated()));
    }

    public function destroy(Request $request, ElementPaie $elementPaie): \Illuminate\Http\Response
    {
        abort_unless($request->user()->can('rh.employes.gerer'), 403);

        $elementPaie->delete();

        return response()->noContent();
    }
}
