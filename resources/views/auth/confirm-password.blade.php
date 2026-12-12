@extends('layouts.reclahub-guest')
@section('title','Confirmer le mot de passe')
@section('content')
<div class="card center">
<h1>Confirmez votre mot de passe</h1>
<p class="muted">Cette partie de l'application est protégée. Saisissez votre mot de passe pour continuer.</p>
<form class="form" method="POST" action="{{ route('password.confirm') }}">@csrf
@if($errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Mot de passe <span class="required">*</span><input type="password" name="password" required autofocus autocomplete="current-password"></label>
<div class="actions"><button class="btn">Confirmer</button></div>
</form>
</div>
@endsection
