<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        // Pour le formulaire d'attribution : services + agents actifs de chaque service
        $services = Service::with(['agents' => fn ($q) => $q->where('role', 'agent')->where('est_actif', true)->orderBy('name')])
            ->orderBy('nom')->get();

        // Service pré-sélectionné : celui déjà choisi, sinon celui conseillé selon le type
        $serviceSuggere = $reclamation->service ?? Service::suggererPourType($reclamation->type);

        return view('admin.reclamations.show', compact('reclamation', 'historiques', 'reponses', 'services', 'serviceSuggere'));
    }

    // Envoyer la réclamation à un agent du service concerné (l'agent est notifié)
    public function attribuer(Request $request, Reclamation $reclamation): RedirectResponse
    {
        if (! in_array($reclamation->statut, ['nouvelle', 'en_cours'], true)) {
            return back()->with('erreur', 'Cette réclamation est déjà clôturée : elle ne peut plus être attribuée.');
        }

        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            // L'agent doit être actif et appartenir bien au service choisi
            'agent_id'   => ['required', Rule::exists('users', 'id')->where(fn ($q) => $q
                ->where('role', 'agent')
                ->where('est_actif', true)
                ->where('service_id', $request->input('service_id'))),
            ],
        ], [
            'service_id.required' => 'Veuillez choisir un service.',
            'agent_id.required'   => 'Veuillez choisir un agent.',
            'agent_id.exists'     => "Cet agent n'est pas disponible dans le service choisi.",
        ]);

        $service = Service::findOrFail($data['service_id']);
        $agent   = User::findOrFail($data['agent_id']);

        // Rien à faire si c'est déjà le bon agent
        if ((int) $reclamation->agent_id === $agent->id && (int) $reclamation->service_id === $service->id) {
            return back()->with('succes', 'Cette réclamation est déjà attribuée à cet agent.');
        }

        DB::transaction(fn () => $reclamation->attribuer($service, $agent, $request->user()));

        return back()->with('succes', "Réclamation envoyée à {$agent->nomComplet()} ({$service->nom}). L'agent a été notifié.");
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
