@extends('reclamations.layout')
@section('title','Tableau de bord')
@section('content')
<div class="heading"><h1>Tableau de bord administrateur</h1></div>

@include('dashboard.partials.cartes')

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:16px">
    <div class="card" style="text-align:center"><div class="muted">Non assignées</div><div style="font-size:2rem;font-weight:700">{{ $nonAssignees }}</div></div>
    <div class="card" style="text-align:center"><div class="muted">Utilisateurs</div><div style="font-size:2rem;font-weight:700">{{ $utilisateurs }}</div></div>
    <div class="card" style="text-align:center"><div class="muted">Actifs</div><div style="font-size:2rem;font-weight:700">{{ $actifs }}</div></div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:12px;margin-bottom:16px">
    @include('dashboard.partials.barres', ['titre' => 'Par service', 'donnees' => $parService])
    @include('dashboard.partials.barres', ['titre' => 'Par catégorie', 'donnees' => $parCategorie])
    @include('dashboard.partials.barres', ['titre' => 'Par priorité', 'donnees' => $parPriorite])
    @include('dashboard.partials.barres', ['titre' => 'Utilisateurs par rôle', 'donnees' => $parRole])
</div>

@include('dashboard.partials.derniers', ['titre' => 'Dernières réclamations', 'afficherAuteur' => true])

<div class="actions" style="margin-top:16px">
    <a class="btn" href="{{ route('admin.reclamations.index') }}">Superviser les réclamations</a>
    <a class="btn grey" href="{{ route('admin.utilisateurs.index') }}">Gérer les utilisateurs</a>
    <a class="btn grey" href="{{ route('admin.services.index') }}">Gérer les services</a>
</div>
@endsection