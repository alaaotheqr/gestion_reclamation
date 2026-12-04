<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    // Clic sur une notification : elle devient "lue" puis on ouvre la réclamation
    public function lire(Notification $notification): RedirectResponse
    {
        // On ne peut lire que SES notifications
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['est_lue' => true]);

        $user = auth()->user();

        if ($user->estDemandeur()) {
            return redirect()->route($user->role . '.suivi.show', $notification->reclamation_id);
        }

        if ($user->estAdmin()) {
            return redirect()->route('admin.reclamations.show', $notification->reclamation_id);
        }

        return back();
    }

    // Bouton "Tout marquer comme lu"
    public function toutLire(): RedirectResponse
    {
        auth()->user()->mesNotifications()->where('est_lue', false)->update(['est_lue' => true]);

        return back();
    }
}
