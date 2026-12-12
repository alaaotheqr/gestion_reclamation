{{-- Tableau de bord AGENT : seulement les réclamations qui lui sont attribuées --}}
@extends('reclamations.layout')
@section('title', 'Tableau de bord')
@section('content')
<div class="heading">
    <h1>Bonjour {{ $user->nomComplet() }}</h1>
    <a class="btn" href="{{ route('agent.reclamations.index') }}">Traiter mes réclamations</a>
</div>

@include('dashboard.partials.cartes', ['cartes' => [
    ['Total attribuées', $total, '--brand'],
    ['En cours', $statuts['en_cours'], '--warn'],
    ['Résolues', $statuts['resolue'], '--ok'],
    ['Rejetées', $statuts['rejetee'], '--bad'],
    ['Priorité haute à résoudre', $urgentes, '--accent'],
]])

<div class="charts" style="margin-bottom: 18px">
    @include('dashboard.partials.graphique', ['nom' => 'statuts', 'titre' => 'Mes réclamations par statut'])
    @include('dashboard.partials.graphique', ['nom' => 'priorites', 'titre' => 'Mes réclamations par priorité'])
</div>

<h3>À traiter en priorité</h3>
<div class="tablewrap">
    <table>
        <thead>
            <tr><th>Titre</th><th>Demandeur</th><th>Catégorie</th><th>Priorité</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse ($aTraiter as $reclamation)
                <tr>
                    <td>{{ $reclamation->titre }}</td>
                    <td>{{ $reclamation->auteur?->nomComplet() ?? '—' }}</td>
                    <td>{{ $reclamation->categorie?->nom ?? '—' }}</td>
                    <td><span class="b p-{{ $reclamation->priorite }}">{{ ucfirst($reclamation->priorite) }}</span></td>
                    <td>{{ $reclamation->created_at->format('d/m/Y') }}</td>
                    {{-- L'agent n'a pas de page par réclamation : on ouvre sa liste de traitement --}}
                    <td><a href="{{ route('agent.reclamations.index') }}">Traiter</a></td>
                </tr>
            @empty
                <tr><td colspan="6">Aucune réclamation en cours.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('dashboard.partials.scripts')
@endsection
