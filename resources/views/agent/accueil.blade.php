@extends('layouts.agent')

@section('title', 'Accueil')

@section('content')

@php
    $statuts = ['nouvelle' => 'Nouvelle', 'en_cours' => 'En cours de traitement', 'resolue' => 'Résolue', 'rejetee' => 'Rejetée'];
    $priorites = ['basse' => 'Basse', 'moyenne' => 'Moyenne', 'haute' => 'Haute', 'urgente' => 'Urgente'];
    $lien = route('agent.reclamations.index');
@endphp

{{-- Styles propres à cette page --}}
<style>
    a.kpi { display: block; text-decoration: none; }
    a.kpi:hover { text-decoration: none; border-top-color: var(--accent); }
    .todo { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid var(--line); }
    .todo:last-child { border-bottom: 0; padding-bottom: 0; }
    .todo-titre { font-weight: 600; color: var(--ink); }
    .todo-info { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 6px; }
    .barre { height: 10px; border-radius: 999px; background: var(--line); overflow: hidden; margin: 8px 0 14px; }
    .barre span { display: block; height: 100%; background: var(--ok); }
    .ligne-statut { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--line); color: var(--text); }
    .ligne-statut:last-child { border-bottom: 0; }
    .ligne-statut:hover { text-decoration: none; background: #fbfaf6; }
</style>

<div class="heading">
    <div>
        <h1 style="margin-bottom: 4px;">Bonjour {{ Auth::user()->prenom }} {{ Auth::user()->name }}</h1>
        <span class="muted">{{ ucfirst(now()->locale('fr')->translatedFormat('l j F Y')) }}</span>
    </div>
</div>

{{-- Indicateurs : chaque carte est un raccourci --}}
<div class="kpis plain">
    <a class="kpi" href="{{ $lien }}">
        <b>{{ $aTraiter->count() }}</b>À traiter
    </a>
    <a class="kpi" href="{{ $lien }}#priorite=haute">
        <b>{{ $prioritaires }}</b>Priorité haute ou urgente
    </a>
    <div class="kpi">
        <b>{{ $tauxResolution }} %</b>Taux de résolution
    </div>
    <a class="kpi" href="{{ route('agent.notifications.index') }}">
        <b>{{ $nombreNonLues }}</b>Notifications non lues
    </a>
</div>

<div class="grid">

    {{-- Colonne de gauche : ce qu'il faut traiter en premier --}}
    <div class="card">
        <h3>À traiter en priorité</h3>

        @forelse($aTraiter->take(5) as $reclamation)
            <div class="todo">
                <div>
                    <div class="todo-titre">{{ $reclamation->titre }}</div>
                    <div class="todo-info">
                        <span class="b p-{{ $reclamation->priorite }}">{{ $priorites[$reclamation->priorite] ?? $reclamation->priorite }}</span>
                        <span class="b b-{{ $reclamation->statut }}">{{ $statuts[$reclamation->statut] ?? $reclamation->statut }}</span>
                        <span class="muted">
                            {{ $reclamation->auteur->prenom ?? '' }} {{ $reclamation->auteur->name ?? '' }}
                            · {{ $reclamation->created_at->locale('fr')->diffForHumans() }}
                        </span>
                    </div>
                </div>
                <a class="btn sm" href="{{ $lien }}#ouvrir={{ $reclamation->id }}">Ouvrir</a>
            </div>
        @empty
            <p class="muted" style="margin: 0;">Tout est à jour : aucune réclamation en attente de traitement.</p>
        @endforelse

        @if($aTraiter->count() > 5)
            <p style="margin: 14px 0 0;">
                <a href="{{ $lien }}">Voir les {{ $aTraiter->count() - 5 }} autres réclamations à traiter →</a>
            </p>
        @endif
    </div>

    {{-- Colonne de droite --}}
    <div>

        <div class="card">
            <h3>Mon avancement</h3>

            <div class="muted">{{ $reclamations->where('statut', 'resolue')->count() }} résolue(s) sur {{ $reclamations->count() }}</div>
            <div class="barre"><span style="width: {{ $tauxResolution }}%;"></span></div>

            @foreach($statuts as $valeur => $libelle)
                <a class="ligne-statut" href="{{ $lien }}#statut={{ $valeur }}">
                    <span class="b b-{{ $valeur }}">{{ $libelle }}</span>
                    <strong>{{ $reclamations->where('statut', $valeur)->count() }}</strong>
                </a>
            @endforeach
        </div>

        <div class="card">
            <h3>Mes réclamations</h3>
            <p class="muted">Consultez, filtrez et traitez toutes les réclamations qui vous sont attribuées.</p>
            <a class="btn" href="{{ $lien }}">Accéder à mes réclamations</a>
        </div>

    </div>

</div>

@endsection