<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Reclamation;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->estAdmin()) {
            return $this->admin();
        }
        if ($user->estAgent()) {
            return $this->agent($user);
        }
        return $this->demandeur($user);
    }

    // Compte par statut, avec tous les statuts presents (0 si aucun)
    private function parStatut($query): array
    {
        $comptes = $query->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')->pluck('total', 'statut');

        $res = [];
        foreach (array_keys(Reclamation::STATUTS) as $code) {
            $res[$code] = (int) ($comptes[$code] ?? 0);
        }
        return $res;
    }

    // Repartition par service ou categorie : ['Nom' => nombre]
    private function repartition(string $colonne, $modeles): array
    {
        $comptes = Reclamation::selectRaw("$colonne as cle, COUNT(*) as total")
            ->groupBy($colonne)->pluck('total', 'cle');

        $res = [];
        foreach ($modeles as $m) {
            $nom = $m->nom ?? $m->name ?? $m->libelle ?? ('#' . $m->id);
            $res[$nom] = (int) ($comptes[$m->id] ?? 0);
        }
        arsort($res);
        return $res;
    }

    private function admin()
    {
        $statuts = $this->parStatut(Reclamation::query());

        return view('dashboard.admin', [
            'statuts'        => $statuts,
            'total'          => array_sum($statuts),
            'parService'     => $this->repartition('service_id', Service::all()),
            'parCategorie'   => $this->repartition('categorie_id', Categorie::all()),
            'parPriorite'    => Reclamation::selectRaw('priorite, COUNT(*) as total')
                                    ->groupBy('priorite')->pluck('total', 'priorite')->all(),
            'derniers'       => Reclamation::with(['auteur', 'service'])->latest()->take(5)->get(),
            'nonAssignees'   => Reclamation::whereNull('agent_id')->where('statut', 'nouvelle')->count(),
            'utilisateurs'   => User::count(),
            'actifs'         => User::where('est_actif', true)->count(),
            'parRole'        => User::selectRaw('role, COUNT(*) as total')
                                    ->groupBy('role')->pluck('total', 'role')->all(),
        ]);
    }

    private function agent(User $user)
    {
        $statuts = $this->parStatut(Reclamation::where('agent_id', $user->id));

        return view('dashboard.agent', [
            'statuts' => $statuts,
            'total'   => array_sum($statuts),
            'derniers' => Reclamation::with(['auteur', 'service'])
                            ->where('agent_id', $user->id)->latest()->take(5)->get(),
        ]);
    }

    private function demandeur(User $user)
    {
        $statuts = $this->parStatut(Reclamation::where('user_id', $user->id));

        return view('dashboard.demandeur', [
            'statuts'  => $statuts,
            'total'    => array_sum($statuts),
            'derniers' => Reclamation::where('user_id', $user->id)->latest()->take(5)->get(),
        ]);
    }
}