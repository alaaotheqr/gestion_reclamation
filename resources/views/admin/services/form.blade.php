@extends('reclamations.layout')
@section('title', $service->exists ? 'Modifier le service' : 'Nouveau service')
@section('content')
<h1>{{ $service->exists ? 'Modifier le service' : 'Nouveau service' }}</h1>

<form class="card form" method="POST"
      action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf
    @if ($service->exists)
        @method('PUT')
    @endif

    <label>Nom du service <span class="required">*</span>
        <input type="text" name="nom" value="{{ old('nom', $service->nom) }}" required autofocus>
    </label>

    <label>Description
        <textarea name="description" rows="3">{{ old('description', $service->description) }}</textarea>
    </label>

    <div class="actions">
        <button class="btn">Enregistrer</button>
        <a class="btn grey" href="{{ route('admin.services.index') }}">Annuler</a>
    </div>
</form>
@endsection
