<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Reclamation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Valeurs possibles en base => texte affiché
    const STATUTS = [
        'nouvelle' => 'Nouvelles',
        'en_cours' => 'En cours',
        'resolue'  => 'Résolues',
        'rejetee'  => 'Rejetées',
    ];

    const PRIORITES = [
        'haute'   => 'Haute',
        'moyenne' => 'Moyenne',
        'basse'   => 'Basse',
    ];

    // Point d'entrée de /dashboard : on prépare les données selon le rôle
    public function index(Request $request)
    {
        $user = $request->user();

        $donnees = match ($user->role) {
            'admin'             => $this->admin(),
            'agent'             => $this->agent($user),
            'employe', 'client' => $this->demandeur($user), // mêmes droits, même page
            default             => abort(403),
        };

        // La page d'accueil commune inclut ensuite la partie qui correspond au rôle
        return view('dashboard', $donnees);
    }

    // ---------- EMPLOYÉ / CLIENT : uniquement SES réclamations ----------
    private function demandeur(User $user): array
    {
        // Ce filtre garantit que chacun ne voit que ses propres réclamations
        $mesReclamations = Reclamation::where('user_id', $user->id);

        $statuts = $this->compter($mesReclamations, 'statut', self::STATUTS);

        return [
            'partie'               => 'dashboard.demandeur',
            'statuts'              => $statuts,
            'total'                => array_sum($statuts),
            'notificationsNonLues' => $user->mesNotifications()->where('est_lue', false)->count(),
            'dernieres'            => $mesReclamations->clone()->with('categorie')->latest()->take(5)->get(),
            'graphiques'           => [
                'statuts' => $this->graphique('doughnut', self::STATUTS, $statuts),
            ],
        ];
    }

    // ---------- AGENT : uniquement les réclamations qui lui sont attribuées ----------
    private function agent(User $user): array
    {
        $mesReclamations = Reclamation::where('agent_id', $user->id);

        $statuts   = $this->compter($mesReclamations, 'statut', self::STATUTS);
        $priorites = $this->compter($mesReclamations, 'priorite', self::PRIORITES);

        // Priorité haute encore ouverte (une réclamation rejetée est déjà terminée)
        $urgentes = $mesReclamations->clone()
            ->where('priorite', 'haute')
            ->whereIn('statut', ['nouvelle', 'en_cours'])
            ->count();

        // À traiter : triées par priorité (haute, moyenne, basse), puis de la plus ancienne à la plus récente
        // (les réclamations qui viennent d'être attribuées par l'admin sont « nouvelle »)
        $ordre = array_keys(self::PRIORITES); // position 0 = haute, 1 = moyenne, 2 = basse
        $aTraiter = $mesReclamations->clone()
            ->whereIn('statut', ['nouvelle', 'en_cours'])
            ->with(['auteur', 'categorie'])
            ->oldest()
            ->get()
            ->sortBy(fn ($reclamation) => array_search($reclamation->priorite, $ordre));

        return [
            'partie'     => 'dashboard.agent',
            'statuts'    => $statuts,
            'total'      => array_sum($statuts),
            'urgentes'   => $urgentes,
            'aTraiter'   => $aTraiter,
            'graphiques' => [
                'statuts'   => $this->graphique('doughnut', self::STATUTS, $statuts),
                'priorites' => $this->graphique('bar', self::PRIORITES, $priorites),
            ],
        ];
    }

    // ---------- ADMIN : statistiques globales ----------
    private function admin(): array
    {
        $statuts = $this->compter(Reclamation::query(), 'statut', self::STATUTS);

        // withCount ajoute "reclamations_count" à chaque ligne ; on trie du plus grand au plus petit
        $categories = Categorie::withCount('reclamations')->orderByDesc('reclamations_count')->orderBy('nom')->get();
        $services   = Service::withCount('reclamations')->orderByDesc('reclamations_count')->orderBy('nom')->get();

        $mois = $this->compterParMois(12);

        // Nouvelles réclamations qui n'ont pas encore d'agent
        $nonAttribuees = Reclamation::where('statut', 'nouvelle')->whereNull('agent_id');

        return [
            'partie'          => 'dashboard.admin',
            'statuts'         => $statuts,
            'total'           => array_sum($statuts),
            'nbNonAttribuees' => $nonAttribuees->count(),
            'nbUtilisateurs'  => User::count(),
            'nbServices'      => $services->count(),
            // Problèmes récurrents : les 3 premiers, sans ceux qui n'ont aucune réclamation
            'topCategories'   => $categories->where('reclamations_count', '>', 0)->take(3),
            'topServices'     => $services->where('reclamations_count', '>', 0)->take(3),
            'nonAttribuees'   => $nonAttribuees->clone()->with(['auteur', 'categorie'])->latest()->take(5)->get(),
            'graphiques'      => [
                'categories' => $this->graphique('bar', $categories->pluck('nom')->all(), $categories->pluck('reclamations_count')->all()),
                'statuts'    => $this->graphique('doughnut', self::STATUTS, $statuts),
                'mois'       => $this->graphique('line', array_keys($mois), $mois),
            ],
        ];
    }

    // ---------- OUTILS ----------

    // Compte les réclamations pour chaque valeur d'une colonne. Exemple : ['nouvelle' => 2, 'en_cours' => 0, ...]
    private function compter(Builder $requete, string $colonne, array $valeurs): array
    {
        $resultat = [];

        foreach (array_keys($valeurs) as $valeur) {
            // clone() : on repart toujours de la requête de départ, sans cumuler les filtres
            $resultat[$valeur] = $requete->clone()->where($colonne, $valeur)->count();
        }

        return $resultat;
    }

    // Compte les réclamations déposées chaque mois. Exemple : ['nov. 2026' => 4, 'déc. 2026' => 7]
    private function compterParMois(int $nombreDeMois): array
    {
        $resultat = [];

        // On part du mois le plus ancien et on avance jusqu'au mois actuel
        for ($i = $nombreDeMois - 1; $i >= 0; $i--) {
            $debut = now()->startOfMonth()->subMonths($i);
            $fin   = $debut->copy()->endOfMonth();

            $nomDuMois = $debut->locale('fr')->translatedFormat('M Y');
            $resultat[$nomDuMois] = Reclamation::whereBetween('created_at', [$debut, $fin])->count();
        }

        return $resultat;
    }

    // Met les données au format attendu par resources/js/dashboard.js (de simples listes)
    private function graphique(string $type, array $libelles, array $valeurs): array
    {
        return [
            'type'     => $type,
            'libelles' => array_values($libelles),
            'valeurs'  => array_values($valeurs),
        ];
    }
}
