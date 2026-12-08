@extends('reclamations.layout')
@section('title', 'Supervision des réclamations')
@section('content')
<div class="heading"><h1>Supervision des réclamations</h1></div>

<!-- Filtres -->
<form class="filters" method="GET" action="{{ route('admin.reclamations.index') }}">
    <select name="statut" aria-label="Statut">
        <option value="">Tous les statuts</option>
        @foreach (\App\Models\Reclamation::STATUTS as $code => $libelle)
            <option value="{{ $code }}" @selected(request('statut') === $code)>{{ $libelle }}</option>
        @endforeach
    </select>
    <select name="service_id" aria-label="Service">
        <option value="">Tous les services</option>
        @foreach ($services as $service)
            <option value="{{ $service->id }}" @selected((string) request('service_id') === (string) $service->id)>{{ $service->nom }}</option>
        @endforeach
    </select>
    <input type="date" name="date_debut" aria-label="Du" title="Du" value="{{ request('date_debut') }}">
    <input type="date" name="date_fin" aria-label="Au" title="Au" value="{{ request('date_fin') }}">
    <button class="btn">Filtrer</button>
    <a class="btn grey" href="{{ route('admin.reclamations.index') }}">Réinitialiser</a>
</form>

<!-- Tableau -->
<div class="tablewrap">
    <table>
        <thead>
            <tr>
                @foreach (['N°', 'Titre', 'Demandeur', 'Service', 'Date', 'Statut', 'Actions'] as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($reclamations as $reclamation)
                <tr>
                    <td><a href="{{ route('admin.reclamations.show', $reclamation) }}">#{{ $reclamation->id }}</a></td>
                    <td><a href="{{ route('admin.reclamations.show', $reclamation) }}">{{ $reclamation->titre }}</a></td>
                    <td>{{ $reclamation->auteur?->nomComplet() }}</td>
                    <td>{{ $reclamation->service?->nom ?? '—' }}</td>
                    <td>{{ $reclamation->created_at->format('d/m/Y') }}</td>
                    <td>
                        <!-- Changement de statut directement depuis le tableau -->
                        <form method="POST" action="{{ route('admin.reclamations.statut', $reclamation) }}">
                            @csrf
                            @method('PATCH')
                            <select name="statut" aria-label="Statut" onchange="this.form.submit()">
                                @foreach (\App\Models\Reclamation::STATUTS as $code => $libelle)
                                    <option value="{{ $code }}" @selected($reclamation->statut === $code)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td><div class="actions"><a href="{{ route('admin.reclamations.show', $reclamation) }}">Détail</a></div></td>
                </tr>
            @empty
                <tr><td colspan="7">Aucune réclamation ne correspond aux filtres.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    <span class="muted">{{ $reclamations->total() }} réclamation(s) — Page {{ $reclamations->currentPage() }} / {{ $reclamations->lastPage() }}</span>
    <div class="actions">
        @if (! $reclamations->onFirstPage())<a class="btn grey sm" href="{{ $reclamations->previousPageUrl() }}">Précédent</a>@endif
        @if ($reclamations->hasMorePages())<a class="btn grey sm" href="{{ $reclamations->nextPageUrl() }}">Suivant</a>@endif
    </div>
</div>
@endsection
