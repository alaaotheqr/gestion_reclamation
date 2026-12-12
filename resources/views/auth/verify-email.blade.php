@extends('layouts.reclahub-guest')
@section('title','Vérification de l\'email')
@section('content')
<div class="card center">
<h1>Vérifiez votre email</h1>
@if(session('status') === 'verification-link-sent')<div class="alert">Un nouveau lien de vérification a été envoyé à votre adresse email.</div>@endif
<p class="muted">Merci pour votre inscription ! Cliquez sur le lien que nous venons de vous envoyer par email pour vérifier votre adresse. Si vous n'avez rien reçu, nous pouvons vous renvoyer un lien.</p>
<div class="row">
<form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn">Renvoyer le lien</button></form>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn grey">Déconnexion</button></form>
</div>
</div>
@endsection
