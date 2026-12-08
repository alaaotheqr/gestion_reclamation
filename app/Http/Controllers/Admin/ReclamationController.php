<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReclamationController extends Controller
{
    // Supervision : toutes les réclamations avec filtres (statut, service, date)
    public function index(Request $request)
    {
        $query = Reclamation::with(['auteur', 'service', 'categorie'])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $reclamations = $query->paginate(10)->withQueryString();
        $services = Service::orderBy('nom')->get();

        return view('admin.reclamations.index', compact('reclamations', 'services'));
    }

    // Détail d'une réclamation (historique + réponses + formulaires)
    public function show(Reclamation $reclamation)
    {
        $reclamation->load(['auteur', 'service', 'categorie', 'agent']);

        $historiques = $reclamation->historiques()->with('auteur')->orderBy('created_at')->orderBy('id')->get();

        $reponses = $reclamation->commentaires()->where('est_reponse', true)
            ->with('auteur')->orderBy('created_at')->orderBy('id')->get();

        return view('admin.reclamations.show', compact('reclamation', 'historiques', 'reponses'));
    }

    // Changer le statut (depuis le tableau ou depuis le détail)
    public function updateStatut(Request $request, Reclamation $reclamation): RedirectResponse
    {
        $request->validate([
            'statut' => ['required', Rule::in(array_keys(Reclamation::STATUTS))],
        ]);

        $modifie = $reclamation->changerStatut($request->statut, $request->user());

        return back()->with('succes', $modifie
            ? 'Statut mis à jour. Le demandeur a été notifié.'
            : 'Cette réclamation a déjà ce statut.');
    }

    // Ajouter une réponse officielle
    public function repondre(Request $request, Reclamation $reclamation): RedirectResponse
    {
        $request->validate([
            'contenu' => ['required', 'string', 'max:2000'],
        ], [
            'contenu.required' => 'Veuillez écrire une réponse.',
        ]);

        $reclamation->ajouterReponse($request->contenu, $request->user());

        return back()->with('succes', 'Réponse envoyée. Le demandeur a été notifié.');
    }
}
