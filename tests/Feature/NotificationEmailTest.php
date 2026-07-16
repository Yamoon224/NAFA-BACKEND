<?php

namespace Tests\Feature;

use App\Mail\NotificationMail;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_notification_envoie_un_email_si_le_canal_est_actif(): void
    {
        Mail::fake();

        $acteurs = $this->creerEntrepriseDeTest();
        $destinataire = $acteurs['employeUser'];
        $destinataire->update(['email' => 'destinataire@test.local', 'notifications_email_actives' => true]);

        app(NotificationService::class)->notifier($destinataire, 'test', 'Titre de test', 'Contenu de test');

        Mail::assertSent(NotificationMail::class, fn (NotificationMail $mail) => $mail->titre === 'Titre de test'
            && $mail->contenu === 'Contenu de test'
            && $mail->hasTo('destinataire@test.local'));
    }

    public function test_aucun_email_nest_envoye_si_le_canal_est_desactive(): void
    {
        Mail::fake();

        $acteurs = $this->creerEntrepriseDeTest();
        $destinataire = $acteurs['employeUser'];
        $destinataire->update(['notifications_email_actives' => false]);

        app(NotificationService::class)->notifier($destinataire, 'test', 'Titre', 'Contenu');

        Mail::assertNothingSent();
    }
}
