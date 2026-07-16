<?php

namespace App\Http\Controllers\Api\Sup;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sup\StoreTicketRequest;
use App\Http\Resources\MessageTicketResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TicketController extends Controller
{
    public function __construct(private readonly TicketService $ticketService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Ticket::query()->with(['categorie', 'demandeur', 'assigneA']);

        if (! $user->can('support.tickets.voir_tous')) {
            $query->where(function ($q) use ($user) {
                $q->where('demandeur_id', $user->id)->orWhere('assigne_a_id', $user->id);
            });
        }

        $tickets = $query
            ->when($request->query('statut'), fn ($q, $statut) => $q->where('statut', $statut))
            ->orderByDesc('created_at')
            ->paginate($request->query('par_page', 25));

        return TicketResource::collection($tickets);
    }

    public function store(StoreTicketRequest $request): TicketResource
    {
        $this->authorize('create', Ticket::class);

        $ticket = $this->ticketService->creer($request->user()->entreprise_id, $request->validated(), $request->user());

        return new TicketResource($ticket->load(['categorie', 'demandeur']));
    }

    public function show(Ticket $ticket): TicketResource
    {
        $this->authorize('view', $ticket);

        return new TicketResource($ticket->load(['categorie', 'demandeur', 'assigneA', 'messages.auteur']));
    }

    public function changerStatut(Request $request, Ticket $ticket): TicketResource
    {
        $this->authorize('gererTickets', Ticket::class);

        $data = $request->validate([
            'statut' => ['required', 'in:nouveau,en_cours,en_attente,resolu,cloture'],
            'assigne_a_id' => ['nullable', 'exists:users,id'],
        ]);

        $this->ticketService->changerStatut($ticket, $data['statut'], $data['assigne_a_id'] ?? null);

        return new TicketResource($ticket->fresh(['categorie', 'demandeur', 'assigneA']));
    }

    public function cloturer(Request $request, Ticket $ticket): TicketResource
    {
        $this->authorize('view', $ticket);

        $data = $request->validate(['satisfaction_note' => ['nullable', 'integer', 'min:1', 'max:5']]);

        if (isset($data['satisfaction_note'])) {
            $this->ticketService->cloturerAvecSatisfaction($ticket, $data['satisfaction_note']);
        } else {
            $this->ticketService->changerStatut($ticket, 'cloture');
        }

        return new TicketResource($ticket->fresh(['categorie', 'demandeur', 'assigneA']));
    }

    public function ajouterMessage(Request $request, Ticket $ticket): MessageTicketResource
    {
        $this->authorize('view', $ticket);

        $data = $request->validate([
            'contenu' => ['required', 'string'],
            'interne' => ['nullable', 'boolean'],
        ]);

        $message = $ticket->messages()->create([
            'auteur_id' => $request->user()->id,
            'contenu' => $data['contenu'],
            'interne' => $data['interne'] ?? false,
        ]);

        return new MessageTicketResource($message->load('auteur'));
    }
}
