<?php

namespace App\Mail;

use App\Models\Reclamation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class StatutChangeMail extends Mailable
{
    public function __construct(
        public Reclamation $reclamation,
        public string $ancienStatut,
        public string $nouveauStatut,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre réclamation #' . $this->reclamation->id . ' a changé de statut',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.statut-change');
    }
}
