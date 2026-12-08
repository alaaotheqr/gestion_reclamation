<?php

namespace App\Mail;

use App\Models\Reclamation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NouvelleReponseMail extends Mailable
{
    public function __construct(
        public Reclamation $reclamation,
        public string $contenu,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle réponse sur votre réclamation #' . $this->reclamation->id,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.nouvelle-reponse');
    }
}
