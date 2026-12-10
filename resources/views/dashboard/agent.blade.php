@extends('reclamations.layout')
@section('title','Tableau de bord')
@section('content')
@php($user = auth()->user())
<div class="heading">
    <h1>Bonjour {{ $user->nomComplet() }}</h1>
    <a class="btn" href="{{ route('agent.reclamations.index') }}">Mes réclamations à traiter</a>
</div>

<p class="muted">Réclamations qui vous sont assignées</p>
@include('dashboard.partials.cartes')
@include('dashboard.partials.derniers', ['titre' => 'Dernières réclamations assignées', 'afficherAuteur' => true])
@endsection