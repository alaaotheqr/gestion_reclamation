{{-- Tableau de bord EMPLOYÉ / CLIENT : la même page pour les deux rôles --}}
@extends('reclamations.layout')
@section('title', 'Tableau de bord')
@section('content')
<div class="heading">
    <h1>Bonjour {{ $user->nomComplet() }}</h1>
    <div class="actions">
        <a class="btn grey" href="{{ route($user->role . '.notifications.index') }}">Mes notifications</a>
        <a class="btn" href="{{ route($user->role . '.reclamations.create') }}">+ Nouvelle réclamation</a>
    </div>
</div>

@include('dashboard.partials.cartes', ['cartes' => [
    ['Total', $total, '--brand'],
    ['Nouvelles', $statuts['nouvelle'], '--info'],
    ['En cours', $statuts['en_cours'], '--warn'],
    ['Résolues', $statuts['resolue'], '--ok'],
    ['Rejetées', $statuts['rejetee'], '--bad'],
    ['Notifications non lues', $notificationsNonLues, '--accent'],
]])

<div class="charts" style="margin-bottom: 18px">
    @include('dashboard.partials.graphique', ['nom' => 'statuts', 'titre' => 'Mes réclamations par statut'])
</div>

<div class="heading">
    <h3 style="margin: 0">Mes 5 dernières réclamations</h3>
    <a href="{{ route($user->role . '.reclamations.index') }}">Voir toutes mes réclamations</a>
</div>
<div class="tablewrap">
    <table>
        <thead>
            <tr><th>Titre</th><th>Catégorie</th><th>Statut</th><th>Date</th></tr>
        </thead>
        <tbody>
            @forelse ($dernieres as $reclamation)
                <tr>
                    <td><a href="{{ route($user->role . '.reclamations.show', $reclamation) }}">{{ $reclamation->titre }}</a></td>
                    <td>{{ $reclamation->categorie?->nom ?? '—' }}</td>
                    <td>@include('reclamations.statut', ['statut' => $reclamation->statut])</td>
                    <td>{{ $reclamation->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Vous n'avez pas encore déposé de réclamation.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('dashboard.partials.scripts')
@endsection
