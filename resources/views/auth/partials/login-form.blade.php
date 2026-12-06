<form class="form" method="POST" action="{{ route('login') }}">@csrf
@if(($showErrors ?? true) && $errors->any())<div class="alert err">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<label>Email <span class="required">*</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
<label>Mot de passe <span class="required">*</span><input type="password" name="password" required autocomplete="current-password"></label>
<label class="muted"><input type="checkbox" name="remember"> Se souvenir de moi</label>
<div class="actions"><button class="btn">Se connecter</button>@if(Route::has('password.request'))<a href="{{ route('password.request') }}">Mot de passe oublié ?</a>@endif</div>
</form>
