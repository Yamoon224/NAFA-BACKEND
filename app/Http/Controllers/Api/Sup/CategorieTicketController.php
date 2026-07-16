<?php

namespace App\Http\Controllers\Api\Sup;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategorieTicketResource;
use App\Models\CategorieTicket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategorieTicketController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CategorieTicketResource::collection(CategorieTicket::orderBy('nom')->get());
    }

    public function store(Request $request): CategorieTicketResource
    {
        $this->authorize('gererTickets', CategorieTicket::class);

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'delai_prise_en_charge_minutes' => ['nullable', 'integer', 'min:1'],
            'delai_resolution_minutes' => ['nullable', 'integer', 'min:1'],
        ]);

        return new CategorieTicketResource(CategorieTicket::create($data));
    }

    public function update(Request $request, CategorieTicket $categorieTicket): CategorieTicketResource
    {
        $this->authorize('gererTickets', CategorieTicket::class);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'delai_prise_en_charge_minutes' => ['nullable', 'integer', 'min:1'],
            'delai_resolution_minutes' => ['nullable', 'integer', 'min:1'],
        ]);

        $categorieTicket->update($data);

        return new CategorieTicketResource($categorieTicket);
    }

    public function destroy(CategorieTicket $categorieTicket): \Illuminate\Http\Response
    {
        $this->authorize('gererTickets', CategorieTicket::class);

        $categorieTicket->delete();

        return response()->noContent();
    }
}
