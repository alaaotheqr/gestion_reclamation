@extends('layouts.reclahub-guest')
@section('title','Inscription')
@section('content')
<div class="card center">
<h1>Créer un compte</h1>
@include('auth.partials.register-form')
<p class="muted auth-switch">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
</div>
@endsection
