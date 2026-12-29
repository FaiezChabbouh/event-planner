@extends('layout')
@section('content')
<div class="panel">
<h1>Créer un compte</h1>
<form method="post" action="{{ route('register') }}">@csrf
<label>Nom<input name="name" value="{{ old('name') }}" required></label>
<label>E-mail<input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Téléphone (facultatif)<input name="phone" value="{{ old('phone') }}"></label>
<label>Mot de passe (8 caractères min.)<input type="password" name="password" required></label>
<label>Confirmation<input type="password" name="password_confirmation" required></label>
<button>S’inscrire</button>
</form>
<p class="mut">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
</div>
@endsection
