@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Modifier un Patient</h1>

    <!-- Formulaire de modification -->
    <form action="{{ route('patients.update', $patient->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ $patient->nom }}" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" value="{{ $patient->prenom }}" required>
        </div>

        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de naissance</label>
            <input type="date" name="date_naissance" id="date_naissance" class="form-control" value="{{ $patient->date_naissance }}" required>
        </div>

        <div class="mb-3">
            <label for="sexe" class="form-label">Sexe</label>
            <select name="sexe" id="sexe" class="form-select" required>
                <option value="Homme" {{ $patient->sexe == 'Homme' ? 'selected' : '' }}>Homme</option>
                <option value="Femme" {{ $patient->sexe == 'Femme' ? 'selected' : '' }}>Femme</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" name="telephone" id="telephone" class="form-control" value="{{ $patient->telephone }}">
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <textarea name="adresse" id="adresse" class="form-control">{{ $patient->adresse }}</textarea>
        </div>

        <div class="mb-3">
            <label for="antecedents" class="form-label">Antécédents médicaux</label>
            <textarea name="antecedents" id="antecedents" class="form-control">{{ $patient->antecedents }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
