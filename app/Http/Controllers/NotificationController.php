<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // ---------- Cloche du header (tous les rôles) ----------

    // Clic sur une notification : elle devient "lue" puis on ouvre la réclamation
    public function lire(Notification $notification): RedirectResponse
    {
        // On ne peut lire que SES notifications
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['est_lue' => true]);

        $user = auth()->user();

        if ($user->estDemandeur()) {
            return redirect()->route($user->role.'.suivi.show', $notification->reclamation_id);
        }

        if ($user->estAdmin()) {
            return redirect()->route('admin.reclamations.show', $notification->reclamation_id);
        }

        if ($user->role === 'agent') {
            return redirect()->route('agent.reclamations.index');
        }

        return back();
    }

    // Bouton "Tout marquer comme lu"
    public function toutLire(): RedirectResponse
    {
        auth()->user()->mesNotifications()->where('est_lue', false)->update(['est_lue' => true]);

        return back();
    }

    // ---------- Page "Mes notifications" (employé, client, agent) ----------

    // Afficher les notifications
    public function index()
    {
        // Employé et client : pas de page notifications, on reste sur RéclaHub
        if (Auth::user()->estDemandeur()) {
            return redirect()->route(Auth::user()->role.'.reclamations.index');
        }

        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        $nombreNonLues = Notification::where('user_id', Auth::id())
            ->where('est_lue', false)
            ->count();

        $role = Auth::user()->role;

        // L'agent a sa propre page, les autres utilisent celle de l'employé
        $vue = $role === 'agent'
            ? 'agent.notifications.index'
            : 'employe.notifications.index';

        return view($vue, compact(
            'notifications',
            'nombreNonLues',
            'role'
        ));
    }

    // Marquer une seule notification comme lue
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->update([
            'est_lue' => true,
        ]);

        $role = Auth::user()->role;

        return redirect()
            ->route($role.'.notifications.index')
            ->with('success', 'Notification marquée comme lue.');
    }

    // Marquer toutes les notifications comme lues
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('est_lue', false)
            ->update([
                'est_lue' => true,
            ]);

        $role = Auth::user()->role;

        return redirect()
            ->route($role.'.notifications.index')
            ->with('success', 'Toutes vos notifications ont été marquées comme lues.');
    }
}
