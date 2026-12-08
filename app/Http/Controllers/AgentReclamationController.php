<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Historique;
use App\Models\Notification;

class AgentReclamationController extends Controller
{
    // Afficher les réclamations attribuées à l'agent
    public function index()
    {
        $reclamations = Auth::user()
            ->reclamationsTraitees()
            ->with([
                'auteur',
                'agent',
                'categorie',
                'service',
                'commentaires.auteur',
                'historiques.auteur',
                'piecesJointes'
            ])
            ->orderByDesc('created_at')
            ->get();

        return view('agent.reclamations.index', compact('reclamations'));
    }

    // Modifier le statut d'une réclamation
    public function updateStatut(Request $request, int $reclamation)
    {
        $validated = $request->validate([
            'statut' => 'required|in:en_cours,resolue,rejetee',
        ]);

        $reclamationModel = Auth::user()
            ->reclamationsTraitees()
            ->whereKey($reclamation)
            ->firstOrFail();

        $ancienStatut = $reclamationModel->statut;
        $nouveauStatut = $validated['statut'];

        if ($ancienStatut === $nouveauStatut) {
            return back()->with('success', 'Le statut est inchangé.');
        }

        DB::transaction(function () use (
            $reclamationModel,
            $ancienStatut,
            $nouveauStatut
        ) {
            $reclamationModel->update([
                'statut' => $nouveauStatut,
            ]);

            Historique::create([
                'reclamation_id' => $reclamationModel->id,
                'user_id' => Auth::id(),
                'action' => "Statut modifié de {$ancienStatut} à {$nouveauStatut}",
            ]);

            Notification::create([
                'user_id' => $reclamationModel->user_id,
                'reclamation_id' => $reclamationModel->id,
                'message' => "Le statut de votre réclamation « {$reclamationModel->titre} » a été modifié : {$nouveauStatut}.",
                'est_lue' => false,
            ]);
        });

        return back()->with('success', 'Statut modifié avec succès.');
    }

    // Ajouter une réponse à une réclamation
    public function storeCommentaire(Request $request, int $reclamation)
    {
        $validated = $request->validate([
            'contenu' => 'required|string|max:2000',
        ]);

        $reclamationModel = Auth::user()
            ->reclamationsTraitees()
            ->whereKey($reclamation)
            ->firstOrFail();

        DB::transaction(function () use ($reclamationModel, $validated) {

            $reclamationModel->commentaires()->create([
                'user_id' => Auth::id(),
                'contenu' => $validated['contenu'],
                'est_reponse' => true,
            ]);

            Notification::create([
                'user_id' => $reclamationModel->user_id,
                'reclamation_id' => $reclamationModel->id,
                'message' => "L'agent a répondu à votre réclamation « {$reclamationModel->titre} ».",
                'est_lue' => false,
            ]);
        });

        return back()->with('success', 'Votre réponse a été ajoutée avec succès.');
    }
}
