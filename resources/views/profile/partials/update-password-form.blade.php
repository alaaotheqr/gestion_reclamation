<form class="card form" method="post" action="{{ route('password.update') }}">@csrf @method('put')
<h3>Modifier le mot de passe</h3>
<p class="muted">Utilisez un mot de passe long et difficile à deviner pour sécuriser votre compte.</p>
@if(session('status') === 'password-updated')<div class="alert">Mot de passe modifié.</div>@endif
@if($errors->updatePassword->any())<div class="alert err">@foreach($errors->updatePassword->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Mot de passe actuel <span class="required">*</span><input type="password" name="current_password" required autocomplete="current-password"></label>
<div class="row"><label>Nouveau mot de passe <span class="required">*</span><input type="password" name="password" required autocomplete="new-password"></label><label>Confirmer le mot de passe <span class="required">*</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label></div>
<div class="actions"><button class="btn">Enregistrer</button></div>
</form>
