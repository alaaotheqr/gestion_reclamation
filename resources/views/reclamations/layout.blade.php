<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Mes réclamations') — RéclaHub</title><link rel="stylesheet" href="{{ asset('css/reclamations.css') }}"></head>
<body>
<nav class="nav">
<a class="brand" href="{{ route('employe.reclamations.index') }}">RéclaHub</a>
<a href="{{ route('dashboard') }}">Accueil</a>
<a class="active" href="{{ route('employe.reclamations.index') }}">Mes réclamations</a>
<span class="sp"></span>
@if(Route::has('profile.edit'))<a href="{{ route('profile.edit') }}">{{ auth()->user()->prenom }} {{ auth()->user()->name }} <span class="role">{{ auth()->user()->role }}</span></a>@else<span style="color:white">{{ auth()->user()->name }}</span>@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Déconnexion</button></form>
</nav>
<main class="container">
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@yield('content')
</main><footer class="foot">RéclaHub — Gestion des réclamations</footer>
</body></html>
