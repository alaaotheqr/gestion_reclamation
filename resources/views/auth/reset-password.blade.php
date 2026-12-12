@extends('layouts.reclahub-guest')
@section('title','Nouveau mot de passe')
@section('content')
<div class="card center">
<h1>Nouveau mot de passe</h1>
<form class="form" method="POST" action="{{ route('password.store') }}">@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}">
@if($errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Email <span class="required">*</span><input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"></label>
<label>Nouveau mot de passe <span class="required">*</span><input type="password" name="password" required autocomplete="new-password"></label>
<label>Confirmer le mot de passe <span class="required">*</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
<div class="actions"><button class="btn">Enregistrer</button></div>
</form>
<p class="muted auth-switch"><a href="{{ route('login') }}">Retour à la connexion</a></p>
</div>
@endsection
