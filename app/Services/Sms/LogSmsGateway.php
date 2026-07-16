<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

/**
 * Implémentation par défaut : journalise le SMS au lieu de l'envoyer.
 *
 * Aucune passerelle SMS n'est spécifiée par le cahier des charges (§8.2
 * mentionne une « passerelle SMS » à intégrer, sans fournisseur imposé).
 * Pour activer un envoi réel, implémenter SmsGateway pour le fournisseur
 * choisi (Twilio, Vonage, un agrégateur local…) et changer le binding
 * dans AppServiceProvider.
 */
class LogSmsGateway implements SmsGateway
{
    public function envoyer(string $telephone, string $message): void
    {
        Log::channel('single')->info("[SMS simulé] à {$telephone} : {$message}");
    }
}
