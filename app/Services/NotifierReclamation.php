<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Reclamation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotifierReclamation
{
    public function envoyer(User $destinataire, Reclamation $reclamation, string $message): void
    {
        Notification::create([
            'user_id' => $destinataire->id,
            'reclamation_id' => $reclamation->id,
            'message' => $message,
            'est_lue' => false,
        ]);

        Mail::raw($message, function ($mail) use ($destinataire, $reclamation) {
            $mail->to($destinataire->email)
                ->subject('Mise à jour de votre réclamation')
                ->text($message . "\n\nRéclamation : " . $reclamation->titre);
        });
    }
}