@extends('reclamations.layout')
@section('title','Accueil')
@section('content')
@php($user = auth()->user())
<div class="heading">
    <h1>Bonjour {{ $user->prenom }} {{ $user->name }}</h1>
    @if($user->estDemandeur())<a class="btn" href="{{ route($user->role.'.reclamations.create') }}">+ Nouvelle réclamation</a>@endif
</div>

<div class="card">
    <h3>Bienvenue sur RéclaHub</h3>
    <p class="muted">Vous êtes connecté.</p>
    @if($user->estDemandeur())
        <div class="actions"><a class="btn grey" href="{{ route($user->role.'.reclamations.index') }}">Voir mes réclamations</a></div>
    @endif
</div>
@endsection
