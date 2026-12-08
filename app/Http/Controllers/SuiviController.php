<?php

namespace App\Http\Controllers;

use App\Models\Reclamation;

// Le suivi (statut, historique, réponses) est affiché sur les pages RéclaHub
// "Mes réclamations" : ces routes restent pour les liens des emails et notifications.
class SuiviController extends Controller
{
    // Liste de MES réclamations
    public function index()
    {
        return redirect()->route(auth()->user()->role.'.reclamations.index');
    }

    // Suivi d'une réclamation : on ouvre sa page de détail RéclaHub
    public function show(Reclamation $reclamation)
    {
        // On ne peut suivre que SES réclamations
        abort_unless($reclamation->user_id === auth()->id(), 403);

        return redirect()->route(auth()->user()->role.'.reclamations.show', $reclamation);
    }
}
