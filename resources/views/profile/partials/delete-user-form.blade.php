<form class="card form" method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ? Cette action est définitive.')">@csrf @method('delete')
<h3>Supprimer le compte</h3>
<p class="muted">Une fois votre compte supprimé, toutes ses données seront définitivement effacées. Saisissez votre mot de passe pour confirmer.</p>
@if($errors->userDeletion->any())<div class="alert err">@foreach($errors->userDeletion->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Mot de passe <span class="required">*</span><input type="password" name="password" required autocomplete="current-password"></label>
<div class="actions"><button class="btn red">Supprimer mon compte</button></div>
</form>
