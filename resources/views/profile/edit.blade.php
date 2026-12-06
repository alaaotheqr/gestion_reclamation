@extends('reclamations.layout')
@section('title','Mon profil')
@section('content')
<h1>Mon profil</h1>
@include('profile.partials.update-profile-information-form')
@include('profile.partials.update-password-form')
@include('profile.partials.delete-user-form')
@endsection
