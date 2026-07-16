<?php

namespace Tests\Feature;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SupportTest extends TestCase
{
    use RefreshDatabase;

    public function test_chaque_ticket_recoit_une_reference_unique_a_louverture(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();
        $token = $this->tokenPour($acteurs['employeUser']);

        $response = $this->postJson('/api/v1/support/tickets', [
            'sujet' => 'Problème imprimante',
            'description' => 'Ne fonctionne plus',
        ], ['Authorization' => "Bearer {$token}"]);

        $response->assertCreated();
        $this->assertMatchesRegularExpression('/^TCK-\d{4}-\d{4}$/', $response->json('data.reference'));
        $this->assertNotNull($response->json('data.ouvert_le'));
        $this->assertSame('nouveau', $response->json('data.statut'));
    }

    public function test_le_compteur_de_sla_se_suspend_pendant_le_statut_en_attente(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        Sanctum::actingAs($acteurs['employeUser']);
        $ticket = $this->postJson('/api/v1/support/tickets', ['sujet' => 'Test SLA']);
        $ticketId = $ticket->json('data.id');

        Sanctum::actingAs($acteurs['agentSupportUser']);
        $this->postJson("/api/v1/support/tickets/{$ticketId}/statut", ['statut' => 'en_attente'])->assertOk();

        $this->travel(30)->minutes();

        $this->postJson("/api/v1/support/tickets/{$ticketId}/statut", ['statut' => 'en_cours'])->assertOk();

        $ticketModel = Ticket::find($ticketId);
        $this->assertGreaterThanOrEqual(29, $ticketModel->temps_attente_minutes);
        $this->assertLessThanOrEqual(31, $ticketModel->temps_attente_minutes);
        $this->assertNull($ticketModel->mis_en_attente_le);
    }

    public function test_un_employe_ne_voit_que_ses_propres_tickets(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        Sanctum::actingAs($acteurs['employeUser']);
        $this->postJson('/api/v1/support/tickets', ['sujet' => 'Ticket de l\'employé'])->assertCreated();

        Sanctum::actingAs($acteurs['managerUser']);
        $this->postJson('/api/v1/support/tickets', ['sujet' => 'Ticket du manager'])->assertCreated();

        Sanctum::actingAs($acteurs['employeUser']);
        $response = $this->getJson('/api/v1/support/tickets');

        $sujets = collect($response->json('data'))->pluck('sujet')->all();
        $this->assertSame(["Ticket de l'employé"], $sujets);
    }

    public function test_un_agent_support_voit_tous_les_tickets(): void
    {
        $acteurs = $this->creerEntrepriseDeTest();

        Sanctum::actingAs($acteurs['employeUser']);
        $this->postJson('/api/v1/support/tickets', ['sujet' => 'Ticket 1'])->assertCreated();

        Sanctum::actingAs($acteurs['managerUser']);
        $this->postJson('/api/v1/support/tickets', ['sujet' => 'Ticket 2'])->assertCreated();

        Sanctum::actingAs($acteurs['agentSupportUser']);
        $response = $this->getJson('/api/v1/support/tickets');

        $this->assertCount(2, $response->json('data'));
    }
}
