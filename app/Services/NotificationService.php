<?php

namespace App\Services;

use App\Models\NotificationInterne;
use App\Models\User;

class NotificationService
{
    public function notifier(User $destinataire, string $type, string $titre, ?string $message = null, ?string $lien = null): NotificationInterne
    {
        return NotificationInterne::create([
            'entreprise_id' => $destinataire->entreprise_id,
            'user_id' => $destinataire->id,
            'type' => $type,
            'titre' => $titre,
            'message' => $message,
            'lien' => $lien,
        ]);
    }
}
