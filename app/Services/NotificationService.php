<?php

namespace App\Services;

use App\Mail\NotificationMail;
use App\Models\NotificationInterne;
use App\Models\User;
use App\Services\Sms\SmsGateway;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function __construct(private readonly SmsGateway $smsGateway)
    {
    }

    /**
     * Crée la notification in-app et relaie vers e-mail / SMS selon les
     * préférences de l'utilisateur (§5.10 : canaux configurables).
     */
    public function notifier(User $destinataire, string $type, string $titre, ?string $message = null, ?string $lien = null): NotificationInterne
    {
        $notification = NotificationInterne::create([
            'entreprise_id' => $destinataire->entreprise_id,
            'user_id' => $destinataire->id,
            'type' => $type,
            'titre' => $titre,
            'message' => $message,
            'lien' => $lien,
        ]);

        if ($destinataire->notifications_email_actives && $destinataire->email) {
            Mail::to($destinataire->email)->send(new NotificationMail(
                $titre,
                $message,
                $lien,
                $destinataire->entreprise?->raison_sociale ?? 'Nafa ERP',
            ));
        }

        if ($destinataire->notifications_sms_actives && $destinataire->telephone) {
            $this->smsGateway->envoyer($destinataire->telephone, "{$titre}".($message ? " — {$message}" : ''));
        }

        return $notification;
    }
}
