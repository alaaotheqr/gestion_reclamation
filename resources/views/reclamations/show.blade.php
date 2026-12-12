@extends('reclamations.layout')
@section('title','Détail et suivi')
@section('content')
<div class="heading"><h1>#{{ $reclamation->id }} — {{ $reclamation->titre }}</h1>@include('reclamations.statut',['statut'=>$reclamation->statut])</div>
<div class="grid"><div><section class="card"><h3>Détails</h3><p class="muted">{{ $reclamation->created_at?->format('d/m/Y H:i') }} · Catégorie : {{ $categorie->nom ?? 'Non définie' }} · Type : {{ $reclamation->type ?? '—' }} · Priorité : <span class="b p-{{ $reclamation->priorite }}">{{ ucfirst($reclamation->priorite) }}</span></p><p class="description">{{ $reclamation->description }}</p>
@forelse($pieces as $p)<a class="attach" href="{{ route(auth()->user()->role.'.reclamations.telecharger',[$reclamation,$p->id]) }}">Pièce jointe : {{ $p->nom_fichier }}</a>@empty<p class="muted">Aucune pièce jointe.</p>@endforelse
@if($reclamation->statut==='nouvelle' && !$reclamation->agent_id)<div class="actions"><a class="btn grey sm" href="{{ route(auth()->user()->role.'.reclamations.edit',$reclamation) }}">Modifier</a></div>@endif</section>
<section class="card"><h3>Échanges</h3>@forelse($commentaires as $c)<div class="comment {{ $c->est_reponse ? 'off' : '' }}"><strong>{{ $c->prenom }} {{ $c->name }}</strong> <span class="muted">{{ $c->created_at }}</span>@if($c->est_reponse) <span class="b b-resolue">Réponse officielle</span>@endif<div class="description">{{ $c->contenu }}</div></div>@empty<p class="muted">Aucun commentaire.</p>@endforelse
<form method="POST" action="{{ route(auth()->user()->role.'.reclamations.commenter',$reclamation) }}">@csrf<textarea aria-label="Votre message" name="contenu" rows="4" required maxlength="2000" placeholder="Votre message...">{{ old('contenu') }}</textarea><button class="btn">Envoyer</button></form></section></div>
<section class="card"><h3>Historique</h3><ul class="timeline">@forelse($historiques as $h)<li><span class="muted">{{ $h->created_at }}</span><div>{{ $h->action }}</div></li>@empty<li>Aucun événement enregistré.</li>@endforelse</ul></section></div>
@endsection
