{{-- Tableau de bord ADMIN : statistiques globales --}}
@extends('reclamations.layout')
@section('title', 'Tableau de bord')
@section('content')
<div class="heading">
    <h1>Tableau de bord administrateur</h1>
    <div class="actions">
        <a class="btn" href="{{ route('admin.reclamations.index') }}">Réclamations</a>
        <a class="btn grey" href="{{ route('admin.utilisateurs.index') }}">Utilisateurs</a>
        <a class="btn grey" href="{{ route('admin.services.index') }}">Services</a>
    </div>
</div>

@include('dashboard.partials.cartes', ['cartes' => [
    ['Total des réclamations', $total, '--brand'],
    ['Nouvelles non attribuées', $nbNonAttribuees, '--info'],
    ['En cours', $statuts['en_cours'], '--warn'],
    ['Résolues', $statuts['resolue'], '--ok'],
    ['Rejetées', $statuts['rejetee'], '--bad'],
    ['Utilisateurs', $nbUtilisateurs, '--line-strong'],
    ['Services', $nbServices, '--line-strong'],
]])

{{-- 2 graphiques par ligne sur ordinateur, 1 sur mobile --}}
<div class="charts" style="margin-bottom: 18px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr))">
    @include('dashboard.partials.graphique', ['nom' => 'categories', 'titre' => 'Réclamations par catégorie'])
    @include('dashboard.partials.graphique', ['nom' => 'statuts', 'titre' => 'Réclamations par statut'])
    @include('dashboard.partials.graphique', ['nom' => 'periode', 'titre' => 'Réclamations sur les 6 derniers mois'])
    @include('dashboard.partials.graphique', ['nom' => 'services', 'titre' => 'Réclamations par service'])
</div>

<h3>Nouvelles réclamations non attribuées</h3>
<div class="tablewrap">
    <table>
        <thead>
            <tr><th>Titre</th><th>Demandeur</th><th>Catégorie</th><th>Priorité</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse ($nonAttribuees as $reclamation)
                <tr>
                    <td><a href="{{ route('admin.reclamations.show', $reclamation) }}">{{ $reclamation->titre }}</a></td>
                    <td>{{ $reclamation->auteur?->nomComplet() ?? '—' }}</td>
                    <td>{{ $reclamation->categorie?->nom ?? '—' }}</td>
                    <td><span class="b p-{{ $reclamation->priorite }}">{{ ucfirst($reclamation->priorite) }}</span></td>
                    <td>{{ $reclamation->created_at->format('d/m/Y') }}</td>
                    <td>
                        {{-- La page d'attribution n'existe pas encore : bouton désactivé en attendant --}}
                        <button type="button" class="btn sm" disabled style="opacity: .5; cursor: not-allowed" title="Page d'attribution pas encore disponible">Attribuer</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Toutes les réclamations sont attribuées.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('dashboard.partials.scripts')
@endsection
