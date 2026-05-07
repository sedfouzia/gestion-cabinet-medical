@extends('layouts.auth')

@section('title', 'Vérification e-mail')

@section('content')
<h5 class="mb-4 text-center">Vérifiez votre adresse e-mail</h5>

<p class="text-muted text-center mb-4">
    Un lien de vérification a été envoyé à votre adresse e-mail. Veuillez cliquer sur le lien pour vérifier votre compte.
</p>

<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit" class="btn btn-dark w-100">Renvoyer le lien de vérification</button>
</form>

<div class="mt-3 text-center">
    <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-link text-muted">Se déconnecter</button>
    </form>
</div>
@endsection
