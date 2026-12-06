<form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

<form class="card form" method="post" action="{{ route('profile.update') }}">@csrf @method('patch')
<h3>Informations du profil</h3>
<p class="muted">Modifiez vos informations personnelles et votre adresse email.</p>
@if(session('status') === 'profile-updated')<div class="alert">Profil enregistré.</div>@endif
<div class="row"><label>Nom <span class="required">*</span><input name="name" value="{{ old('name', $user->name) }}" required autocomplete="family-name"></label><label>Prénom <span class="required">*</span><input name="prenom" value="{{ old('prenom', $user->prenom) }}" required autocomplete="given-name"></label></div>
<label>Email <span class="required">*</span><input type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username"></label>
@if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
<p class="muted">Votre adresse email n'est pas vérifiée. <button form="send-verification" class="btn grey sm">Renvoyer l'email de vérification</button></p>
@if(session('status') === 'verification-link-sent')<div class="alert">Un nouveau lien de vérification a été envoyé à votre adresse email.</div>@endif
@endif
<div class="actions"><button class="btn">Enregistrer</button></div>
</form>
