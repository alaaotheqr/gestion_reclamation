{{-- Tableau de bord ADMIN : statistiques globales --}}
@include('dashboard.partials.cartes', ['cartes' => [
    ['Total des réclamations', $total, '--brand'],
    ['Nouvelles non attribuées', $nbNonAttribuees, '--info'],
    ['En cours', $statuts['en_cours'], '--warn'],
    ['Résolues', $statuts['resolue'], '--ok'],
    ['Rejetées', $statuts['rejetee'], '--bad'],
    ['Utilisateurs', $nbUtilisateurs, '--brand'],
    ['Services', $nbServices, '--brand'],
]])

{{-- 2 blocs par ligne sur ordinateur, 1 sur mobile --}}
<div class="charts" style="margin-bottom: 18px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr))">
    @include('dashboard.partials.graphique', ['nom' => 'categories', 'titre' => 'Réclamations par catégorie'])
    @include('dashboard.partials.graphique', ['nom' => 'statuts', 'titre' => 'Réclamations par statut'])
    @include('dashboard.partials.graphique', ['nom' => 'mois', 'titre' => 'Réclamations par mois (12 derniers mois)'])

    <section class="card" style="margin-bottom: 0">
        <h3>Problèmes récurrents (top 3)</h3>
        @include('dashboard.partials.top', ['titre' => 'Catégories', 'elements' => $topCategories])
        @include('dashboard.partials.top', ['titre' => 'Services', 'elements' => $topServices])
    </section>
</div>

<h3>Dernières réclamations non attribuées</h3>
<div class="tablewrap">
    <table>
        <thead>
            <tr><th>Titre</th><th>Demandeur</th><th>Catégorie</th><th>Priorité</th><th>Date</th><th>Action</th></tr>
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
