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
    @if($user->estAdmin())
        <div class="actions">
            <a class="btn" href="{{ route('admin.reclamations.index') }}">Superviser les réclamations</a>
            <a class="btn grey" href="{{ route('admin.utilisateurs.index') }}">Gérer les utilisateurs</a>
            <a class="btn grey" href="{{ route('admin.services.index') }}">Gérer les services</a>
        </div>
    @endif
    @if($user->estAgent())
        <div class="actions"><a class="btn" href="{{ route('agent.reclamations.index') }}">Traiter mes réclamations</a></div>
    @endif
</div>

{{-- Tableau de bord du rôle : dashboard/demandeur, dashboard/agent ou dashboard/admin --}}
@include($partie)

{{-- On donne les chiffres au JavaScript, puis on charge Chart.js (via Vite) --}}
<script>window.graphiques = @json($graphiques);</script>
@vite('resources/js/dashboard.js')
@endsection
