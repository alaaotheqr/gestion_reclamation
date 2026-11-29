@extends('reclamations.layout')
@section('content')
<div class="heading"><h1>Mes réclamations</h1><a class="btn" href="{{ route('employe.reclamations.create') }}">+ Nouvelle réclamation</a></div>
@php($statuts = ['nouvelle'=>'Nouvelle','en_cours'=>'En cours de traitement','resolue'=>'Résolue','rejetee'=>'Rejetée'])
<div class="kpis">@foreach($statuts as $v=>$label)<div class="kpi"><b>{{ $counts[$v] ?? 0 }}</b>{{ $label }}</div>@endforeach</div>
<form class="filters" method="GET">
<input name="search" aria-label="Recherche" placeholder="Référence ou titre" value="{{ request('search') }}">
<select name="statut" aria-label="Statut"><option value="">Tous les statuts</option>@foreach($statuts as $v=>$label)<option value="{{ $v }}" @selected(request('statut')===$v)>{{ $label }}</option>@endforeach</select>
<select name="priorite" aria-label="Priorité"><option value="">Toutes priorités</option>@foreach(['basse','moyenne','haute'] as $v)<option value="{{ $v }}" @selected(request('priorite')===$v)>{{ ucfirst($v) }}</option>@endforeach</select>
<select name="categorie" aria-label="Catégorie"><option value="">Toutes catégories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('categorie')==$c->id)>{{ $c->nom }}</option>@endforeach</select>
<button class="btn">Filtrer</button><a class="btn grey" href="{{ route('employe.reclamations.index') }}">Réinitialiser</a></form>
<div class="tablewrap"><table><thead><tr>@foreach(['Référence','Titre','Catégorie','Priorité','Statut','Agent','Date','Actions'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead><tbody>
@forelse($reclamations as $r)<tr><td><a href="{{ route('employe.reclamations.show',$r) }}">REC-{{ $r->created_at?->format('Y') ?? '0000' }}-{{ str_pad($r->id,4,'0',STR_PAD_LEFT) }}</a></td><td><a href="{{ route('employe.reclamations.show',$r) }}">{{ $r->titre }}</a></td><td>{{ $r->categorie_nom }}</td><td><span class="b p-{{ $r->priorite }}">{{ ucfirst($r->priorite) }}</span></td><td>@include('reclamations.statut',['statut'=>$r->statut])</td><td>{{ trim(($r->agent_prenom ?? '').' '.($r->agent_nom ?? '')) ?: '—' }}</td><td>{{ $r->created_at?->format('d/m/Y H:i') }}</td><td><div class="actions"><a href="{{ route('employe.reclamations.show',$r) }}">Voir</a>@if($r->statut==='nouvelle' && !$r->agent_id)<a href="{{ route('employe.reclamations.edit',$r) }}">Modifier</a><form method="POST" action="{{ route('employe.reclamations.destroy',$r) }}" onsubmit="return confirm('Supprimer cette réclamation ?')">@csrf @method('DELETE')<button class="btn red sm">Supprimer</button></form>@endif</div></td></tr>@empty<tr><td colspan="8">Aucune réclamation trouvée.</td></tr>@endforelse
</tbody></table></div>
<div class="pagination"><span class="muted">{{ $reclamations->total() }} réclamation(s) — Page {{ $reclamations->currentPage() }} / {{ $reclamations->lastPage() }}</span><div class="actions">@if(!$reclamations->onFirstPage())<a class="btn grey sm" href="{{ $reclamations->previousPageUrl() }}">Précédent</a>@endif @if($reclamations->hasMorePages())<a class="btn grey sm" href="{{ $reclamations->nextPageUrl() }}">Suivant</a>@endif</div></div>
@endsection
