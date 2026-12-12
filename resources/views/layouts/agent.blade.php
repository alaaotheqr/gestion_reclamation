@php
    $nonLues = \App\Models\Notification::where('user_id', Auth::id())
        ->where('est_lue', false)
        ->count();
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ReclaPro')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agent.css') }}">
</head>
<body>
    <nav class="nav">
        <a class="brand" href="{{ route('dashboard') }}">ReclaPro</a>
        <a href="{{ route('dashboard') }}">Tableau de bord</a>
        <a class="{{ request()->routeIs('agent.reclamations.*') ? 'active' : '' }}"
           href="{{ route('agent.reclamations.index') }}">Réclamations</a>
        <span class="sp"></span>
        <x-cloche-reclahub />
        <a class="{{ request()->routeIs('agent.notifications.*') ? 'active' : '' }}"
           href="{{ route('agent.notifications.index') }}">
            Notifications
            @if($nonLues > 0)
                <span class="badge-n">{{ $nonLues }}</span>
            @endif
        </a>
        <a href="{{ route('profile.edit') }}">
            {{ Auth::user()->prenom }} {{ Auth::user()->name }}
            <span class="role">Agent</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Déconnexion</button>
        </form>
    </nav>

    <main class="container">
        @yield('content')
    </main>
<script src="{{ asset('js/glass.js') }}"></script>
</body>
</html>