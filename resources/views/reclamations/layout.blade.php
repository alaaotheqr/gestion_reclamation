<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Mes réclamations') — RéclaHub</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body>
@php($user = auth()->user())
<nav class="nav">
<a class="brand" href="{{ route('dashboard') }}">RéclaHub</a>
<a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Accueil</a>
@if($user->estDemandeur())<a class="{{ request()->routeIs('*.reclamations.*') ? 'active' : '' }}" href="{{ route($user->role.'.reclamations.index') }}">Mes réclamations</a>@endif
<span class="sp"></span>
@if(Route::has('profile.edit'))<a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">{{ $user->prenom }} {{ $user->name }} <span class="role">{{ $user->role }}</span></a>@else<span style="color:white">{{ $user->name }}</span>@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Déconnexion</button></form>
</nav>
<main class="container">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@yield('content')
</main><footer class="foot">RéclaHub — Gestion des réclamations</footer>
</body></html>
