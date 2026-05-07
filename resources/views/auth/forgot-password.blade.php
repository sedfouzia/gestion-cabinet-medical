@extends('layouts.auth')

@section('title', 'Mot de passe oublié')

@section('content')
<h5 class="mb-4 text-center">Mot de passe oublié</h5>

<p class="text-muted text-center mb-4">
    Entrez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.
</p>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Adresse e-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
    </div>

    <button type="submit" class="btn btn-dark w-100">Envoyer le lien</button>

    <div class="mt-3 text-center">
        <a href="{{ route('login') }}">Retour à la connexion</a>
    </div>
</form>
@endsection
