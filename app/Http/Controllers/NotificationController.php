<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    // Afficher les notifications
    public function index()
    {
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
            'est_lue' => true
        ]);

        $role = Auth::user()->role;

        return redirect()
            ->route($role . '.notifications.index')
            ->with('success', 'Notification marquée comme lue.');
    }

    // Marquer toutes les notifications comme lues
    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('est_lue', false)
            ->update([
                'est_lue' => true
            ]);

        $role = Auth::user()->role;

        return redirect()
            ->route($role . '.notifications.index')
            ->with('success', 'Toutes vos notifications ont été marquées comme lues.');
    }
}