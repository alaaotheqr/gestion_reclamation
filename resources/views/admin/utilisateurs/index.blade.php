@extends('reclamations.layout')
@section('title', 'Gestion des utilisateurs')
@section('content')
<div class="heading">
    <h1>Gestion des utilisateurs</h1>
    <a class="btn" href="{{ route('admin.utilisateurs.create') }}">+ Nouvel utilisateur</a>
</div>

<div class="tablewrap">
    <table>
        <thead>
            <tr>
                @foreach (['Nom', 'Email', 'Rôle', 'Service', 'Compte', 'Actions'] as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($utilisateurs as $utilisateur)
                <tr>
                    <td><strong>{{ $utilisateur->nomComplet() }}</strong></td>
                    <td>{{ $utilisateur->email }}</td>
                    <td>{{ $utilisateur->libelleRole() }}</td>
                    <td>{{ $utilisateur->service?->nom ?? '—' }}</td>
                    <td>
                        @if ($utilisateur->est_actif)
                            <span class="b b-resolue">Actif</span>
                        @else
                            <span class="b b-rejetee">Désactivé</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.utilisateurs.edit', $utilisateur) }}">Modifier</a>
                            @if ($utilisateur->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.utilisateurs.actif', $utilisateur) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn sm {{ $utilisateur->est_actif ? 'red' : '' }}">
                                        {{ $utilisateur->est_actif ? 'Désactiver' : 'Réactiver' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="pagination">
    <span class="muted">{{ $utilisateurs->total() }} utilisateur(s) — Page {{ $utilisateurs->currentPage() }} / {{ $utilisateurs->lastPage() }}</span>
    <div class="actions">
        @if (! $utilisateurs->onFirstPage())<a class="btn grey sm" href="{{ $utilisateurs->previousPageUrl() }}">Précédent</a>@endif
        @if ($utilisateurs->hasMorePages())<a class="btn grey sm" href="{{ $utilisateurs->nextPageUrl() }}">Suivant</a>@endif
    </div>
</div>
@endsection
