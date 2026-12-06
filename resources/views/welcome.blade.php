@extends('layouts.reclahub-guest')
@section('title','Accueil')
@section('full')
@php
    // Onglet ouvert : inscription si demandé (?tab=register) ou si le formulaire d'inscription vient d'échouer
    $onglet = request('tab') === 'register' || old('prenom') !== null || $errors->hasAny(['name', 'prenom', 'role', 'password_confirmation'])
        ? 'register' : 'login';
@endphp

<main class="lp-split">
    <section class="lp-hero">
        <h1>Déposez et suivez vos réclamations.</h1>
        <p class="lp-lead">RéclaHub permet aux clients et aux employés de l'entreprise d'envoyer une réclamation, puis de suivre son traitement jusqu'à la réponse.</p>
    </section>

    <section class="lp-auth">
        <div class="lp-auth-inner">
            @if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
            @auth
                <h2>Vous êtes connecté</h2>
                <p class="muted">Retrouvez vos réclamations dans votre espace.</p>
                <a class="btn" href="{{ route('dashboard') }}">Accéder à mon espace</a>
            @else
                <div class="lp-tabs" role="tablist">
                    <a href="{{ url('/') }}?tab=login" role="tab" data-tab="login" aria-selected="{{ $onglet === 'login' ? 'true' : 'false' }}">Se connecter</a>
                    <a href="{{ url('/') }}?tab=register" role="tab" data-tab="register" aria-selected="{{ $onglet === 'register' ? 'true' : 'false' }}">S'inscrire</a>
                </div>
                <div data-panel="login" @if($onglet !== 'login') hidden @endif>
                    <h2>Connexion</h2>
                    <p class="muted">Connectez-vous pour accéder à vos réclamations.</p>
                    @include('auth.partials.login-form', ['showErrors' => $onglet === 'login'])
                </div>
                <div data-panel="register" @if($onglet !== 'register') hidden @endif>
                    <h2>Créer un compte</h2>
                    <p class="muted">Quelques informations suffisent pour commencer.</p>
                    @include('auth.partials.register-form', ['showErrors' => $onglet === 'register'])
                </div>
            @endauth
        </div>
    </section>
</main>

@guest
<script>
    // Bascule entre les onglets sans recharger la page
    document.querySelectorAll('.lp-tabs [data-tab]').forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelectorAll('.lp-tabs [data-tab]').forEach(function (t) {
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
            });
            document.querySelectorAll('[data-panel]').forEach(function (p) {
                p.hidden = p.dataset.panel !== tab.dataset.tab;
            });
            history.replaceState(null, '', tab.href);
        });
    });
</script>
@endguest
@endsection
