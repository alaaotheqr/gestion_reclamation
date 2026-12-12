@extends('layouts.reclahub-guest')
@section('title','Mot de passe oublié')
@section('content')
<div class="card center">
<h1>Mot de passe oublié</h1>
<p class="muted">Indiquez votre adresse email : nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>
<form class="form" method="POST" action="{{ route('password.email') }}">@csrf
@if($errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Email <span class="required">*</span><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
<div class="actions"><button class="btn">Envoyer le lien</button></div>
</form>
<p class="muted auth-switch"><a href="{{ route('login') }}">Retour à la connexion</a></p>
</div>
@endsection
