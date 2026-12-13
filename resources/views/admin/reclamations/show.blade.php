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
        <!-- Attribuer à un agent du service concerné -->
        <section class="card">
            <h3>Envoyer à un agent</h3>
            @if ($reclamation->agent)
                <p class="muted">Actuellement : {{ $reclamation->agent->nomComplet() }} ({{ $reclamation->service?->nom }})</p>
            @elseif ($serviceSuggere)
                <p class="muted">Service conseillé selon le type : {{ $serviceSuggere->nom }}</p>
            @endif

            @if (in_array($reclamation->statut, ['nouvelle', 'en_cours'], true))
                <form method="POST" action="{{ route('admin.reclamations.attribuer', $reclamation) }}">
                    @csrf
                    @method('PATCH')
                    @php($serviceChoisi = old('service_id', $serviceSuggere?->id))
                    <select name="service_id" id="attrib-service" aria-label="Service" required>
                        <option value="">Choisir un service</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected((string) $serviceChoisi === (string) $service->id)>{{ $service->nom }}</option>
                        @endforeach
                    </select>
                    <select name="agent_id" id="attrib-agent" aria-label="Agent" required>
                        <option value="">Choisir un agent</option>
                        @foreach ($services as $service)
                            @foreach ($service->agents as $agent)
                                <option value="{{ $agent->id }}" data-service="{{ $service->id }}"
                                        @selected((string) old('agent_id', $reclamation->agent_id) === (string) $agent->id)>{{ $agent->nomComplet() }}</option>
                            @endforeach
                        @endforeach
                    </select>
                    <button class="btn">{{ $reclamation->agent ? 'Réattribuer' : 'Envoyer à l\'agent' }}</button>
                </form>
                <script>
                    // N'affiche que les agents du service choisi
                    (function () {
                        var service = document.getElementById('attrib-service');
                        var agent = document.getElementById('attrib-agent');
                        function filtrer() {
                            Array.prototype.forEach.call(agent.options, function (o) {
                                if (!o.value) { return; }
                                var visible = o.getAttribute('data-service') === service.value;
                                o.hidden = !visible;
                                o.disabled = !visible;
                                if (!visible && o.selected) { agent.value = ''; }
                            });
                        }
                        service.addEventListener('change', filtrer);
                        filtrer();
                    })();
                </script>
            @else
                <p class="muted">Réclamation clôturée : plus d'attribution possible.</p>
            @endif
        </section>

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
