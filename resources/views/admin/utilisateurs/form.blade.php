@extends('reclamations.layout')
@section('title', $utilisateur->exists ? "Modifier l'utilisateur" : 'Nouvel utilisateur')
@section('content')
<h1>{{ $utilisateur->exists ? "Modifier l'utilisateur" : 'Nouvel utilisateur' }}</h1>

<form class="card form" method="POST"
      action="{{ $utilisateur->exists ? route('admin.utilisateurs.update', $utilisateur) : route('admin.utilisateurs.store') }}">
    @csrf
    @if ($utilisateur->exists)
        @method('PUT')
    @endif

    <div class="row">
        <label>Nom <span class="required">*</span>
            <input type="text" name="name" value="{{ old('name', $utilisateur->name) }}" required autofocus>
        </label>
        <label>Prénom <span class="required">*</span>
            <input type="text" name="prenom" value="{{ old('prenom', $utilisateur->prenom) }}" required>
        </label>
    </div>

    <label>Email <span class="required">*</span>
        <input type="email" name="email" value="{{ old('email', $utilisateur->email) }}" required>
    </label>

    <div class="row">
        <label>Rôle <span class="required">*</span>
            <select id="role" name="role" required>
                <option value="">-- Choisir --</option>
                @foreach (['admin' => 'Administrateur', 'agent' => 'Agent', 'employe' => 'Employé', 'client' => 'Client (citoyen)'] as $code => $libelle)
                    <option value="{{ $code }}" @selected(old('role', $utilisateur->role) === $code)>{{ $libelle }}</option>
                @endforeach
            </select>
        </label>

        <!-- Service (seulement pour un agent) -->
        <label id="bloc-service">Service de l'agent <span class="required">*</span>
            <select name="service_id">
                <option value="">-- Choisir --</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" @selected((string) old('service_id', $utilisateur->service_id) === (string) $service->id)>{{ $service->nom }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div class="row">
        <label>Mot de passe @unless ($utilisateur->exists)<span class="required">*</span>@endunless
            <input type="password" name="password" autocomplete="new-password" @required(! $utilisateur->exists)>
        </label>
        <label>Confirmer le mot de passe
            <input type="password" name="password_confirmation" autocomplete="new-password">
        </label>
    </div>
    @if ($utilisateur->exists)
        <p class="muted">Laissez le mot de passe vide pour ne pas le changer.</p>
    @endif

    <div class="actions">
        <button class="btn">Enregistrer</button>
        <a class="btn grey" href="{{ route('admin.utilisateurs.index') }}">Annuler</a>
    </div>
</form>

<script>
    // Le champ "Service" n'apparaît que pour le rôle agent
    (function () {
        const role = document.getElementById('role');
        const bloc = document.getElementById('bloc-service');
        const maj = () => { bloc.style.display = role.value === 'agent' ? '' : 'none'; };
        role.addEventListener('change', maj);
        maj();
    })();
</script>
@endsection
