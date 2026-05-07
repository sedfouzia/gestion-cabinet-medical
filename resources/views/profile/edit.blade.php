@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Paramètres</h1>

    {{-- Card 1: Profile Information --}}
    <div class="card mb-4">
        <div class="card-header">Informations du profil</div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark">Enregistrer</button>
            </form>
        </div>
    </div>

    {{-- Card 2: Update Password --}}
    <div class="card mb-4">
        <div class="card-header">Changer le mot de passe</div>
        <div class="card-body">
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Mot de passe actuel</label>
                    <input type="password" name="current_password" id="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                    @error('current_password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                    @error('password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-dark">Mettre à jour</button>
            </form>
        </div>
    </div>

    {{-- Card 3: Delete Account --}}
    <div class="card mb-4">
        <div class="card-header text-danger">Supprimer le compte</div>
        <div class="card-body">
            <p class="text-muted">Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Cette action est irréversible.</p>

            <form action="{{ route('profile.destroy') }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="mb-3">
                    <label for="delete_current_password" class="form-label">Mot de passe actuel</label>
                    <input type="password" name="current_password" id="delete_current_password" class="form-control @error('current_password', 'deleteAccount') is-invalid @enderror" required>
                    @error('current_password', 'deleteAccount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">Supprimer le compte</button>
            </form>
        </div>
    </div>
</div>
@endsection
