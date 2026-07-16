<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $titre,
        public readonly ?string $contenu,
        public readonly ?string $lien,
        public readonly string $entrepriseNom,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "[{$this->entrepriseNom}] {$this->titre}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notification', with: [
            'titre' => $this->titre,
            'contenu' => $this->contenu,
            'lien' => $this->lien,
            'entrepriseNom' => $this->entrepriseNom,
        ]);
    }
}
