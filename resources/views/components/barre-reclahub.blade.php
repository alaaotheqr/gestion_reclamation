
{{-- Barre de navigation unique de RéclaHub, utilisée par toutes les pages après connexion --}}

@php($user = auth()->user())

<nav class="nav">

    <a class="brand" href="{{ route('dashboard') }}">
        <x-logo />
    </a>

    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"
       href="{{ route('dashboard') }}">
        Accueil
    </a>

    @if($user->estDemandeur())
        <a class="{{ request()->routeIs('*.reclamations.*') ? 'active' : '' }}"
           href="{{ route($user->role.'.reclamations.index') }}">
            Mes réclamations
        </a>
    @endif

    @if($user->estAdmin())
        <a class="{{ request()->routeIs('admin.reclamations.*') ? 'active' : '' }}"
           href="{{ route('admin.reclamations.index') }}">
            Réclamations
        </a>

        <a class="{{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}"
           href="{{ route('admin.utilisateurs.index') }}">
            Utilisateurs
        </a>

        <a class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}"
           href="{{ route('admin.services.index') }}">
            Services
        </a>
    @endif

    @if($user->role === 'agent')
        <a class="{{ request()->routeIs('agent.reclamations.*') ? 'active' : '' }}"
           href="{{ route('agent.reclamations.index') }}">
            Réclamations
        </a>

        <a class="{{ request()->routeIs('agent.notifications.*') ? 'active' : '' }}"
           href="{{ route('agent.notifications.index') }}">
            Notifications
        </a>
    @endif

    <span class="sp"></span>

    {{-- Cloche de notifications --}}
    <x-cloche-reclahub />

    @if(Route::has('profile.edit'))
        <a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"
           href="{{ route('profile.edit') }}">
            {{ $user->prenom }} {{ $user->name }}
            <span class="role">{{ $user->role }}</span>
        </a>
    @else
        <span style="color:white">{{ $user->name }}</span>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>

</nav>
