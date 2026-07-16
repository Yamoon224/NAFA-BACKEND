<?php

namespace App\Console\Commands;

use App\Services\TicketEscalationService;
use Illuminate\Console\Command;

class EscaladerTicketsEnRetard extends Command
{
    protected $signature = 'tickets:escalader';

    protected $description = "Escalade les tickets non pris en charge dans le délai de leur catégorie (§5.8)";

    public function handle(TicketEscalationService $ticketEscalationService): int
    {
        $nombre = $ticketEscalationService->escaladerTicketsEnRetard();

        $this->info("{$nombre} ticket(s) escaladé(s).");

        return self::SUCCESS;
    }
}
