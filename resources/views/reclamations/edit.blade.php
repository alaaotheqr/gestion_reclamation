@extends('reclamations.layout')
@section('title','Modifier une réclamation')
@section('content')
<h1>Modifier la réclamation #{{ $reclamation->id }}</h1>
<form class="card form" method="POST" action="{{ route('employe.reclamations.update',$reclamation) }}" enctype="multipart/form-data">@csrf @method('PUT')
@include('reclamations.form')
<div class="actions"><button class="btn">Enregistrer</button><a class="btn grey" href="{{ route('employe.reclamations.show',$reclamation) }}">Annuler</a></div></form>
<form method="POST" action="{{ route('employe.reclamations.destroy',$reclamation) }}" onsubmit="return confirm('Supprimer cette réclamation ?')">@csrf @method('DELETE')<button class="btn red">Supprimer la réclamation</button></form>
@endsection
