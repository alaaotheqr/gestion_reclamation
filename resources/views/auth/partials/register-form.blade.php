<form class="form" method="POST" action="{{ route('register') }}">@csrf
@if(($showErrors ?? true) && $errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="row"><label>Nom <span class="required">*</span><input name="name" value="{{ old('name') }}" required autocomplete="family-name"></label><label>Prénom <span class="required">*</span><input name="prenom" value="{{ old('prenom') }}" required autocomplete="given-name"></label></div>
<label>Je suis <span class="required">*</span><select name="role" required><option value="">-- Choisir --</option><option value="client" @selected(old('role')==='client')>Client</option><option value="employe" @selected(old('role')==='employe')>Employé de l'entreprise</option></select></label>
<label>Email <span class="required">*</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
<label>Mot de passe <span class="required">*</span><input type="password" name="password" required autocomplete="new-password"></label>
<label>Confirmer le mot de passe <span class="required">*</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
<div class="actions"><button class="btn">S'inscrire</button></div>
</form>
