@extends('reclamations.layout')
@section('title','Nouvelle réclamation')
@section('content')
<h1>Nouvelle réclamation</h1>
<form class="card form" method="POST" action="{{ route(auth()->user()->role.'.reclamations.store') }}" enctype="multipart/form-data">@csrf
@include('reclamations.form')
<div class="actions"><button class="btn">Enregistrer</button><a class="btn grey" href="{{ route(auth()->user()->role.'.reclamations.index') }}">Annuler</a></div></form>
@endsection
