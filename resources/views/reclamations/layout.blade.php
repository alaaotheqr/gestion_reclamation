<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Mes réclamations') — RéclaHub</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body>
@php($user = auth()->user())
<nav class="nav">
<a class="brand" href="{{ route('dashboard') }}">RéclaHub</a>
<a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Accueil</a>
@if($user->estDemandeur())
<a class="{{ request()->routeIs('*.reclamations.*') ? 'active' : '' }}" href="{{ route($user->role.'.reclamations.index') }}">Mes réclamations</a>
<a class="{{ request()->routeIs('*.suivi.*') ? 'active' : '' }}" href="{{ route($user->role.'.suivi.index') }}">Suivi</a>
<a class="{{ request()->routeIs('*.notifications.*') ? 'active' : '' }}" href="{{ route($user->role.'.notifications.index') }}">Notifications</a>
@endif
@if($user->estAdmin())
<a class="{{ request()->routeIs('admin.reclamations.*') ? 'active' : '' }}" href="{{ route('admin.reclamations.index') }}">Réclamations</a>
<a class="{{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}" href="{{ route('admin.utilisateurs.index') }}">Utilisateurs</a>
<a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">Services</a>
@endif
@if($user->role === 'agent')
<a class="{{ request()->routeIs('agent.reclamations.*') ? 'active' : '' }}" href="{{ route('agent.reclamations.index') }}">Réclamations</a>
<a class="{{ request()->routeIs('agent.notifications.*') ? 'active' : '' }}" href="{{ route('agent.notifications.index') }}">Notifications</a>
@endif
<span class="sp"></span>
@if(Route::has('profile.edit'))<a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">{{ $user->prenom }} {{ $user->name }} <span class="role">{{ $user->role }}</span></a>@else<span style="color:white">{{ $user->name }}</span>@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Déconnexion</button></form>
</nav>
<main class="container">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@if(session('succes'))<div class="alert">{{ session('succes') }}</div>@endif
@if(session('erreur'))<div class="alert err">{{ session('erreur') }}</div>@endif
@if($errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@yield('content')
</main><footer class="foot">RéclaHub — Gestion des réclamations</footer>
</body></html>
