<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Accueil') — RéclaHub</title><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body>
<nav class="nav">
<a class="brand" href="{{ url('/') }}"><x-logo /></a>
<a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Accueil</a>
<span class="sp"></span>
@auth
<a href="{{ route('dashboard') }}">Mon espace</a>
@else
<a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Se connecter</a>
@if(Route::has('register'))<a class="{{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">S'inscrire</a>@endif
@endauth
</nav>
@hasSection('full')
@yield('full')
@else
<main class="container">
@if(session('status') && session('status') !== 'verification-link-sent')<div class="alert">{{ session('status') }}</div>@endif
@yield('content')
</main>
@endif
</body></html>
