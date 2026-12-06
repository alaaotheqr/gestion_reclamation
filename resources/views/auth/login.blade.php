@extends('layouts.reclahub-guest')
@section('title','Connexion')
@section('content')
<div class="card center">
<h1>Connexion</h1>
@include('auth.partials.login-form')
<p class="muted auth-switch">Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a></p>
</div>
@endsection
