@extends('layout')
@section('content')
<div class="panel">
<h1>Connexion</h1>
<form method="post" action="{{ route('login') }}">@csrf
<label>E-mail<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
<label>Mot de passe<input type="password" name="password" required></label>
<button>Se connecter</button>
</form>
<p class="mut">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
</div>
@endsection
