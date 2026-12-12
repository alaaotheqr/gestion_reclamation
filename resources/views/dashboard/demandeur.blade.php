{{-- Tableau de bord EMPLOYÉ / CLIENT : la même page pour les deux rôles --}}
@include('dashboard.partials.cartes', ['cartes' => [
    ['Total', $total, '--brand'],
    ['Nouvelles', $statuts['nouvelle'], '--info'],
    ['En cours', $statuts['en_cours'], '--warn'],
    ['Résolues', $statuts['resolue'], '--ok'],
    ['Rejetées', $statuts['rejetee'], '--bad'],
    ['Notifications non lues', $notificationsNonLues, '--brand'],
]])

<div class="charts" style="margin-bottom: 18px">
    @include('dashboard.partials.graphique', ['nom' => 'statuts', 'titre' => 'Mes réclamations par statut'])
</div>

<h3>Mes 5 dernières réclamations</h3>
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
