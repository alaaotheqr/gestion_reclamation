<?php

namespace App\Http\Controllers;

use App\Models\Reclamation;

class SuiviController extends Controller
{
    // Liste de MES réclamations avec leur statut
    public function index()
    {
        $reclamations = auth()->user()->reclamations()
            ->with(['service', 'categorie'])
            ->latest()
            ->paginate(10);

        return view('suivi.index', compact('reclamations'));
    }

    // Page de suivi d'une réclamation : statut, historique, réponses
    public function show(Reclamation $reclamation)
    {
        // On ne peut suivre que SES réclamations
        abort_unless($reclamation->user_id === auth()->id(), 403);

        $reclamation->load(['service', 'categorie', 'agent']);

        $historiques = $reclamation->historiques()->with('auteur')->orderBy('created_at')->orderBy('id')->get();

        $reponses = $reclamation->commentaires()->where('est_reponse', true)
            ->with('auteur')->orderBy('created_at')->orderBy('id')->get();

        return view('suivi.show', compact('reclamation', 'historiques', 'reponses'));
    }
}
