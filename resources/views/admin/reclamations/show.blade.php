@extends('reclamations.layout')
@section('title', 'Réclamation #' . $reclamation->id)
@section('content')
<div class="heading">
    <h1>#{{ $reclamation->id }} — {{ $reclamation->titre }}</h1>
    <span class="b b-{{ $reclamation->statut }}">{{ $reclamation->libelleStatut() }}</span>
</div>
<p><a href="{{ route('admin.reclamations.index') }}">← Retour à la liste</a></p>

<div class="grid">
    <div>
        <!-- Détails -->
        <section class="card">
            <h3>Détails</h3>
            <p class="muted">
                Déposée le {{ $reclamation->created_at->format('d/m/Y H:i') }}
                · Priorité : <span class="b p-{{ $reclamation->priorite }}">{{ ucfirst($reclamation->priorite) }}</span>
            </p>
            <p class="description">{{ $reclamation->description }}</p>
            <div class="row">
                <p><span class="muted">Demandeur</span><br>{{ $reclamation->auteur?->nomComplet() }} ({{ $reclamation->auteur?->email }})</p>
                <p><span class="muted">Catégorie</span><br>{{ $reclamation->categorie?->nom ?? '—' }} — {{ $reclamation->type ?? 'Type non précisé' }}</p>
            </div>
            <div class="row">
                <p><span class="muted">Service</span><br>{{ $reclamation->service?->nom ?? '—' }}</p>
                <p><span class="muted">Agent</span><br>{{ $reclamation->agent?->nomComplet() ?? '—' }}</p>
            </div>
        </section>

        <!-- Réponses de l'administration -->
        <section class="card">
            <h3>Réponses de l'administration</h3>
            @forelse ($reponses as $reponse)
                <div class="comment off">
                    <strong>{{ $reponse->auteur?->nomComplet() }}</strong>
                    <span class="muted">{{ $reponse->created_at->format('d/m/Y H:i') }}</span>
                    <div class="description">{{ $reponse->contenu }}</div>
                </div>
            @empty
                <p class="muted">Aucune réponse pour le moment.</p>
            @endforelse

            <form method="POST" action="{{ route('admin.reclamations.reponse', $reclamation) }}">
                @csrf
                <textarea name="contenu" aria-label="Votre réponse" rows="4" required placeholder="Votre réponse au demandeur...">{{ old('contenu') }}</textarea>
                <button class="btn">Envoyer la réponse</button>
            </form>
        </section>
    </div>

    <div>
        <!-- Changer le statut -->
        <section class="card">
            <h3>Changer le statut</h3>
            <form method="POST" action="{{ route('admin.reclamations.statut', $reclamation) }}">
                @csrf
                @method('PATCH')
                <select name="statut" aria-label="Nouveau statut">
                    @foreach (\App\Models\Reclamation::STATUTS as $code => $libelle)
                        <option value="{{ $code }}" @selected($reclamation->statut === $code)>{{ $libelle }}</option>
                    @endforeach
                </select>
                <button class="btn">Enregistrer</button>
            </form>
        </section>

        <!-- Historique -->
        <section class="card">
            <h3>Historique</h3>
            <ul class="timeline">
                @forelse ($historiques as $historique)
                    <li>
                        <span class="muted">{{ $historique->created_at->format('d/m/Y H:i') }} · {{ $historique->auteur?->nomComplet() }}</span>
                        <div>{{ $historique->actionLisible() }}</div>
                    </li>
                @empty
                    <li>Aucun événement enregistré.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
