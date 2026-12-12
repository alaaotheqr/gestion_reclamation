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
    // Valeurs possibles en base => texte affiché sur les graphiques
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

    // Point d'entrée de /dashboard : on choisit la page selon le rôle
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin'             => $this->admin(),
            'agent'             => $this->agent($user),
            'employe', 'client' => $this->demandeur($user),
            default             => abort(403),
        };
    }

    // ---------- EMPLOYÉ / CLIENT : uniquement SES réclamations ----------
    private function demandeur(User $user)
    {
        // Le filtre user_id garantit qu'il ne voit que ses propres données
        $mesReclamations = Reclamation::where('user_id', $user->id);

        $statuts = $this->compter($mesReclamations, 'statut', self::STATUTS);

        return view('dashboard.demandeur', [
            'user'                 => $user,
            'statuts'              => $statuts,
            'total'                => array_sum($statuts),
            'notificationsNonLues' => $user->mesNotifications()->where('est_lue', false)->count(),
            'dernieres'            => $mesReclamations->clone()->with('categorie')->latest()->take(5)->get(),
            'graphiques'           => [
                'statuts' => $this->graphique('doughnut', self::STATUTS, $statuts),
            ],
        ]);
    }

    // ---------- AGENT : uniquement les réclamations qui lui sont attribuées ----------
    private function agent(User $user)
    {
        $mesReclamations = Reclamation::where('agent_id', $user->id);

        $statuts   = $this->compter($mesReclamations, 'statut', self::STATUTS);
        $priorites = $this->compter($mesReclamations, 'priorite', self::PRIORITES);

        // Priorité haute pas encore résolue = encore ouverte (une réclamation rejetée est terminée)
        $urgentes = $mesReclamations->clone()
            ->where('priorite', 'haute')
            ->whereIn('statut', ['nouvelle', 'en_cours'])
            ->count();

        // À traiter : les plus anciennes d'abord, puis on regroupe par priorité (haute, moyenne, basse)
        $ordre = array_keys(self::PRIORITES); // position 0 = haute, 1 = moyenne, 2 = basse
        $aTraiter = $mesReclamations->clone()
            ->where('statut', 'en_cours')
            ->with(['auteur', 'categorie'])
            ->oldest()
            ->get()
            ->sortBy(fn ($reclamation) => array_search($reclamation->priorite, $ordre));

        return view('dashboard.agent', [
            'user'       => $user,
            'statuts'    => $statuts,
            'total'      => array_sum($statuts),
            'urgentes'   => $urgentes,
            'aTraiter'   => $aTraiter,
            'graphiques' => [
                'statuts'   => $this->graphique('doughnut', self::STATUTS, $statuts),
                'priorites' => $this->graphique('bar', self::PRIORITES, $priorites),
            ],
        ]);
    }

    // ---------- ADMIN : statistiques globales ----------
    private function admin()
    {
        $statuts = $this->compter(Reclamation::query(), 'statut', self::STATUTS);

        // withCount ajoute à chaque ligne une colonne "reclamations_count"
        $categories = Categorie::withCount('reclamations')->orderBy('nom')->get()
            ->pluck('reclamations_count', 'nom')->all();
        $services = Service::withCount('reclamations')->orderBy('nom')->get()
            ->pluck('reclamations_count', 'nom')->all();

        // Les réclamations pas encore attribuées n'ont pas de service : on les montre aussi
        $services['Sans service'] = Reclamation::whereNull('service_id')->count();

        $periode = $this->compterParMois(6);

        // Nouvelles réclamations sans agent
        $nonAttribuees = Reclamation::where('statut', 'nouvelle')->whereNull('agent_id');

        return view('dashboard.admin', [
            'statuts'           => $statuts,
            'total'             => array_sum($statuts),
            'nbNonAttribuees'   => $nonAttribuees->count(),
            'nbUtilisateurs'    => User::count(),
            'nbServices'        => Service::count(),
            // Les 10 plus anciennes d'abord : ce sont elles qui attendent depuis le plus longtemps
            'nonAttribuees'     => $nonAttribuees->clone()->with(['auteur', 'categorie'])->oldest()->take(10)->get(),
            'graphiques'        => [
                'categories' => $this->graphique('bar', array_keys($categories), $categories),
                'statuts'    => $this->graphique('doughnut', self::STATUTS, $statuts),
                'periode'    => $this->graphique('line', array_keys($periode), $periode),
                'services'   => $this->graphique('bar', array_keys($services), $services),
            ],
        ]);
    }

    // ---------- OUTILS ----------

    // Compte les réclamations pour chaque valeur d'une colonne. Exemple : ['nouvelle' => 2, 'en_cours' => 0, ...]
    private function compter(Builder $requete, string $colonne, array $valeurs): array
    {
        $resultat = [];

        foreach (array_keys($valeurs) as $valeur) {
            // clone() : on part toujours de la requête de départ, sans cumuler les filtres
            $resultat[$valeur] = $requete->clone()->where($colonne, $valeur)->count();
        }

        return $resultat;
    }

    // Compte les réclamations déposées chaque mois. Exemple : ['juil. 2026' => 4, 'août 2026' => 7, ...]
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

    // Prépare les données d'un graphique pour Chart.js (array_values : le JavaScript veut de simples listes)
    private function graphique(string $type, array $libelles, array $valeurs): array
    {
        return [
            'type'     => $type,
            'libelles' => array_values($libelles),
            'valeurs'  => array_values($valeurs),
        ];
    }
}
