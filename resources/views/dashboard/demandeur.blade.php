@extends('reclamations.layout')
@section('title','Tableau de bord')
@section('content')
@php($user = auth()->user())
<div class="heading">
    <h1>Bonjour {{ $user->nomComplet() }}</h1>
    <a class="btn" href="{{ route($user->role.'.reclamations.create') }}">+ Nouvelle réclamation</a>
</div>

@include('dashboard.partials.cartes')
@include('dashboard.partials.derniers', ['titre' => 'Mes dernières réclamations'])

<div class="actions" style="margin-top:16px">
    <a class="btn grey" href="{{ route($user->role.'.reclamations.index') }}">Voir toutes mes réclamations</a>
</div>
@endsection