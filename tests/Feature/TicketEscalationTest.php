<?php

namespace Tests\Feature;

use App\Models\CategorieTicket;
use App\Models\NotificationInterne;
use App\Models\Ticket;
use App\Services\TicketEscalationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TicketEscalationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_ticket_non_pris_en_charge_dans_le_delai_est_escalade(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        $categorie = CategorieTicket::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'nom' => 'Incident critique',
            'delai_prise_en_charge_minutes' => 30,
        ]);

        Sanctum::actingAs($acteurs['employeUser']);
        $ticket = Ticket::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'categorie_id' => $categorie->id,
            'demandeur_id' => $acteurs['employeUser']->id,
            'reference' => 'TCK-TEST-0001',
            'sujet' => 'Test escalade',
            'priorite' => 'normale',
            'statut' => 'nouveau',
            'origine' => 'interne',
            'ouvert_le' => now()->subMinutes(45),
        ]);

        $nombre = app(TicketEscalationService::class)->escaladerTicketsEnRetard();

        $this->assertSame(1, $nombre);

        $ticket->refresh();
        // La priorité initiale était « normale » : l'escalade la relève d'un cran, à « haute ».
        $this->assertSame('haute', $ticket->priorite);
        $this->assertNotNull($ticket->escalade_le);

        $this->assertTrue(
            NotificationInterne::where('user_id', $acteurs['agentSupportUser']->id)
                ->where('type', 'ticket_escalade')
                ->exists()
        );
    }

    public function test_un_ticket_pris_en_charge_dans_les_temps_nest_pas_escalade(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        $categorie = CategorieTicket::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'nom' => 'Standard',
            'delai_prise_en_charge_minutes' => 60,
        ]);

        $ticket = Ticket::create([
            'entreprise_id' => $acteurs['entreprise']->id,
            'categorie_id' => $categorie->id,
            'demandeur_id' => $acteurs['employeUser']->id,
            'reference' => 'TCK-TEST-0002',
            'sujet' => 'Test sans escalade',
            'priorite' => 'basse',
            'statut' => 'nouveau',
            'origine' => 'interne',
            'ouvert_le' => now()->subMinutes(10),
        ]);

        $nombre = app(TicketEscalationService::class)->escaladerTicketsEnRetard();

        $this->assertSame(0, $nombre);
        $this->assertSame('basse', $ticket->fresh()->priorite);
    }
}
