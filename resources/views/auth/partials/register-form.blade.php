<form class="form" method="POST" action="{{ route('register') }}">@csrf
@if(($showErrors ?? true) && $errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="row"><label>Nom <span class="required">*</span><input name="name" value="{{ old('name') }}" required autocomplete="family-name"></label><label>Prénom <span class="required">*</span><input name="prenom" value="{{ old('prenom') }}" required autocomplete="given-name"></label></div>
<p class="muted">Inscription réservée aux clients.</p>
<label>Email <span class="required">*</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
<label>Mot de passe <span class="required">*</span><input type="password" name="password" required autocomplete="new-password"></label>
<label>Confirmer le mot de passe <span class="required">*</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
<div class="actions"><button class="btn">S'inscrire</button></div>
</form>