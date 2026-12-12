
@extends('layouts.agent')

@section('title', 'Mes réclamations attribuées')

@section('content')

{{-- Styles propres à la page agent --}}
<link rel="stylesheet" href="{{ asset('css/agent.css') }}">

@php
    $statuts = [
        'nouvelle' => 'Nouvelle',
        'en_cours' => 'En cours de traitement',
        'resolue' => 'Résolue',
        'rejetee' => 'Rejetée'
    ];

    $priorites = [
        'basse' => 'Basse',
        'moyenne' => 'Moyenne',
        'haute' => 'Haute'
    ];
@endphp

<h1>Mes réclamations attribuées</h1>

{{-- Compteurs --}}
<div class="kpis">
    @foreach($statuts as $valeur => $libelle)
        <div class="kpi">
            <b>{{ $reclamations->where('statut', $valeur)->count() }}</b>
            {{ $libelle }}
        </div>
    @endforeach
</div>

@if($reclamations->isEmpty())

    <div class="card">
        <p class="muted">Aucune réclamation ne vous est attribuée pour le moment.</p>
    </div>

@else

    {{-- Filtres --}}
    <form class="filters" id="filtres">
        <input
            type="search"
            id="f-texte"
            placeholder="Rechercher..."
            aria-label="Rechercher"
        >

        <select id="f-statut" aria-label="Statut">
            <option value="">Tous les statuts</option>
            @foreach($statuts as $valeur => $libelle)
                <option value="{{ $valeur }}">{{ $libelle }}</option>
            @endforeach
        </select>

        <select id="f-priorite" aria-label="Priorité">
            <option value="">Toutes priorités</option>
            @foreach($priorites as $valeur => $libelle)
                <option value="{{ $valeur }}">{{ $libelle }}</option>
            @endforeach
        </select>

        <select id="f-categorie" aria-label="Catégorie">
            <option value="">Toutes catégories</option>
            @foreach($reclamations->pluck('categorie.nom')->filter()->unique() as $nom)
                <option value="{{ $nom }}">{{ $nom }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn">Filtrer</button>
    </form>

    {{-- Tableau des réclamations --}}
    <div class="tablewrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Auteur</th>
                    <th>Agent</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($reclamations as $reclamation)
                    <tr
                        class="ligne"
                        data-texte="{{ $reclamation->titre }} {{ $reclamation->auteur->prenom ?? '' }} {{ $reclamation->auteur->name ?? '' }}"
                        data-statut="{{ $reclamation->statut }}"
                        data-priorite="{{ $reclamation->priorite }}"
                        data-categorie="{{ $reclamation->categorie->nom ?? '' }}"
                    >
                        <td>{{ $reclamation->id }}</td>

                        <td>
                            <button
                                type="button"
                                class="link"
                                onclick="ouvrirDetails({{ $reclamation->id }})"
                            >
                                {{ $reclamation->titre }}
                            </button>
                        </td>

                        <td>{{ $reclamation->categorie->nom ?? 'Non définie' }}</td>

                        <td>
                            <span class="b p-{{ $reclamation->priorite }}">
                                {{ $priorites[$reclamation->priorite] ?? $reclamation->priorite }}
                            </span>
                        </td>

                        <td>
                            <span class="b b-{{ $reclamation->statut }}">
                                {{ $statuts[$reclamation->statut] ?? $reclamation->statut }}
                            </span>
                        </td>

                        <td>
                            {{ $reclamation->auteur->prenom ?? '' }}
                            {{ $reclamation->auteur->name ?? '' }}
                        </td>

                        <td>
                            {{ $reclamation->agent->prenom ?? '' }}
                            {{ $reclamation->agent->name ?? '—' }}
                        </td>

                        <td>{{ $reclamation->created_at->format('d/m/Y H:i') }}</td>

                        <td>
                            <div class="actions">

                                {{-- Modifier le statut --}}
                                <form
                                    action="{{ route('agent.reclamations.updateStatut', $reclamation->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <select name="statut" aria-label="Nouveau statut">
                                        <option value="en_cours" {{ $reclamation->statut == 'en_cours' ? 'selected' : '' }}>
                                            En cours
                                        </option>

                                        <option value="resolue" {{ $reclamation->statut == 'resolue' ? 'selected' : '' }}>
                                            Résolue
                                        </option>

                                        <option value="rejetee" {{ $reclamation->statut == 'rejetee' ? 'selected' : '' }}>
                                            Rejetée
                                        </option>
                                    </select>

                                    <button type="submit" class="btn sm">
                                        Modifier
                                    </button>
                                </form>

                                {{-- Actions --}}
                                <button
                                    type="button"
                                    class="btn grey sm"
                                    onclick="ouvrirCommentaires({{ $reclamation->id }})"
                                >
                                    Commentaires ({{ $reclamation->commentaires->count() }})
                                </button>

                                <button
                                    type="button"
                                    class="btn grey sm"
                                    onclick="ouvrirHistorique({{ $reclamation->id }})"
                                >
                                    Historique ({{ $reclamation->historiques->count() }})
                                </button>

                                <button
                                    type="button"
                                    class="btn grey sm"
                                    onclick="ouvrirDetails({{ $reclamation->id }})"
                                >
                                    Détails
                                </button>

                            </div>
                        </td>
                    </tr>
                @endforeach

                <tr id="aucun" hidden>
                    <td colspan="9" class="muted">
                        Aucune réclamation ne correspond aux filtres.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Fenêtres modales --}}
    @foreach($reclamations as $reclamation)

        {{-- Fenêtre des commentaires --}}
        <div id="commentModal-{{ $reclamation->id }}" class="modal">
            <div class="card">

                <div class="modal-head">
                    <h2>Commentaires</h2>

                    <button
                        type="button"
                        class="btn grey sm"
                        onclick="fermerCommentaires({{ $reclamation->id }})"
                    >
                        Fermer ✕
                    </button>
                </div>

                <p>Réclamation : {{ $reclamation->titre }}</p>

                @forelse($reclamation->commentaires as $commentaire)
                    <div class="comment {{ $commentaire->est_reponse ? 'off' : '' }}">

                        <strong>
                            {{ $commentaire->auteur->prenom ?? '' }}
                            {{ $commentaire->auteur->name ?? 'Utilisateur' }}

                            @if($commentaire->est_reponse)
                                <span class="muted">(Réponse)</span>
                            @endif
                        </strong>

                        <span class="muted">
                            {{ $commentaire->created_at->format('d/m/Y H:i') }}
                        </span>

                        <div class="pre">{{ $commentaire->contenu }}</div>
                    </div>
                @empty
                    <p class="muted">
                        Aucun commentaire pour cette réclamation.
                    </p>
                @endforelse

                <h3>Écrire une réponse</h3>

                <form
                    action="{{ route('agent.reclamations.storeCommentaire', $reclamation->id) }}"
                    method="POST"
                    onsubmit="memoriserModal('commentModal-{{ $reclamation->id }}')"
                >
                    @csrf

                    <textarea
                        name="contenu"
                        required
                        maxlength="2000"
                        rows="4"
                        placeholder="Écrivez votre réponse ici..."
                    >{{ old('contenu') }}</textarea>

                    <button type="submit" class="btn">
                        Envoyer la réponse
                    </button>
                </form>

            </div>
        </div>

        {{-- Fenêtre de l'historique --}}
        <div id="historiqueModal-{{ $reclamation->id }}" class="modal">
            <div class="card">

                <div class="modal-head">
                    <h2>Historique de la réclamation</h2>

                    <button
                        type="button"
                        class="btn grey sm"
                        onclick="fermerHistorique({{ $reclamation->id }})"
                    >
                        Fermer ✕
                    </button>
                </div>

                <p>Réclamation : {{ $reclamation->titre }}</p>

                <ul class="timeline">
                    @forelse($reclamation->historiques->sortByDesc('created_at') as $historique)
                        <li>
                            <p>{{ $historique->action }}</p>

                            <span class="muted">
                                Par :
                                {{ $historique->auteur->prenom ?? '' }}
                                {{ $historique->auteur->name ?? 'Utilisateur inconnu' }}
                                — {{ $historique->created_at->format('d/m/Y à H:i') }}
                            </span>
                        </li>
                    @empty
                        <li class="muted">
                            Aucun historique disponible pour cette réclamation.
                        </li>
                    @endforelse
                </ul>

            </div>
        </div>

        {{-- Fenêtre des détails --}}
        <div id="detailsModal-{{ $reclamation->id }}" class="modal">
            <div class="card">

                <div class="modal-head">
                    <h2>Détails de la réclamation</h2>

                    <button
                        type="button"
                        class="btn grey sm"
                        onclick="fermerDetails({{ $reclamation->id }})"
                    >
                        Fermer ✕
                    </button>
                </div>

                <h3>{{ $reclamation->titre }}</h3>

                <div class="row">

                    <div class="comment">
                        <strong>Auteur :</strong>
                        <p>
                            {{ $reclamation->auteur->prenom ?? '' }}
                            {{ $reclamation->auteur->name ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <div class="comment">
                        <strong>Agent responsable :</strong>
                        <p>
                            {{ $reclamation->agent->prenom ?? '' }}
                            {{ $reclamation->agent->name ?? 'Non attribué' }}
                        </p>
                    </div>

                    <div class="comment">
                        <strong>Catégorie :</strong>
                        <p>
                            {{ $reclamation->categorie->nom ?? 'Non définie' }}
                            — {{ $reclamation->type ?? 'Type non précisé' }}
                        </p>
                    </div>

                    <div class="comment">
                        <strong>Service :</strong>
                        <p>{{ $reclamation->service->nom ?? 'Non défini' }}</p>
                    </div>

                    <div class="comment">
                        <strong>Priorité :</strong>
                        <p>
                            <span class="b p-{{ $reclamation->priorite }}">
                                {{ $priorites[$reclamation->priorite] ?? $reclamation->priorite }}
                            </span>
                        </p>
                    </div>

                    <div class="comment">
                        <strong>Statut :</strong>
                        <p>
                            <span class="b b-{{ $reclamation->statut }}">
                                {{ $statuts[$reclamation->statut] ?? $reclamation->statut }}
                            </span>
                        </p>
                    </div>

                    <div class="comment">
                        <strong>Date de création :</strong>
                        <p>{{ $reclamation->created_at->format('d/m/Y à H:i') }}</p>
                    </div>

                </div>

                <h3>Description</h3>

                <div class="comment pre">
                    {{ $reclamation->description ?: 'Aucune description disponible.' }}
                </div>

                <h3>Pièces jointes</h3>

                @forelse($reclamation->piecesJointes as $pieceJointe)
                    <div class="comment">
                        <p>{{ $pieceJointe->nom_fichier }}</p>

                        <p class="muted">
                            Type : {{ $pieceJointe->type ?? 'Non précisé' }}
                        </p>

                        <a
                            href="{{ \Illuminate\Support\Facades\Storage::url($pieceJointe->chemin) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="attach"
                        >
                            Ouvrir la pièce jointe
                        </a>
                    </div>
                @empty
                    <p class="muted">
                        Aucune pièce jointe pour cette réclamation.
                    </p>
                @endforelse

            </div>
        </div>

    @endforeach

@endif

<script>
    // Ouvrir et fermer les fenêtres
    function afficher(id, visible) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.style.display = visible ? 'flex' : 'none';
        }
    }

    function ouvrirCommentaires(id) {
        afficher('commentModal-' + id, true);
    }

    function fermerCommentaires(id) {
        afficher('commentModal-' + id, false);
    }

    function ouvrirHistorique(id) {
        afficher('historiqueModal-' + id, true);
    }

    function fermerHistorique(id) {
        afficher('historiqueModal-' + id, false);
    }

    function ouvrirDetails(id) {
        afficher('detailsModal-' + id, true);
    }

    function fermerDetails(id) {
        afficher('detailsModal-' + id, false);
    }

    // Garder la fenêtre des commentaires ouverte après l'envoi
    function memoriserModal(id) {
        sessionStorage.setItem('modalOuverte', id);
    }

    const modalOuverte = sessionStorage.getItem('modalOuverte');

    if (modalOuverte) {
        sessionStorage.removeItem('modalOuverte');

        const modal = document.getElementById(modalOuverte);

        if (modal) {
            modal.style.display = 'flex';

            const carte = modal.querySelector('.card');

            const messageSucces = @json(session('success'));

            if (messageSucces) {
                const alerte = document.createElement('div');

                alerte.className = 'alert';
                alerte.textContent = messageSucces;

                carte.querySelector('.modal-head').after(alerte);
            }

            carte.scrollTop = carte.scrollHeight;
        }
    }

    // Fermer en cliquant à l'extérieur
    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });

    // Filtres sans rechargement de la page
    const filtres = document.getElementById('filtres');

    if (filtres) {
        const normaliser = texte =>
            texte.normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();

        filtres.addEventListener('submit', function (event) {
            event.preventDefault();

            const texte = normaliser(
                document.getElementById('f-texte').value
            );

            let visibles = 0;

            document.querySelectorAll('tr.ligne').forEach(function (ligne) {

                const ok = normaliser(ligne.dataset.texte).includes(texte)
                    && ['statut', 'priorite', 'categorie'].every(function (champ) {

                        const valeur = document.getElementById('f-' + champ).value;

                        return !valeur || ligne.dataset[champ] === valeur;
                    });

                ligne.hidden = !ok;

                if (ok) {
                    visibles++;
                }
            });

            document.getElementById('aucun').hidden = visibles > 0;
        });

        // Liens venant de la page d'accueil
        // Exemple : #statut=en_cours ou #priorite=haute
        const params = new URLSearchParams(
            window.location.hash.slice(1)
        );

        ['statut', 'priorite'].forEach(function (champ) {
            const liste = document.getElementById('f-' + champ);

            if (params.get(champ) && liste) {
                liste.value = params.get(champ);
            }
        });

        if (params.get('statut') || params.get('priorite')) {
            filtres.dispatchEvent(
                new Event('submit', { cancelable: true })
            );
        }

        if (params.get('ouvrir')) {
            ouvrirDetails(params.get('ouvrir'));
        }
    }
</script>

@endsection
