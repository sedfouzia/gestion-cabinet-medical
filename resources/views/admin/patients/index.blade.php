@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Liste des Patients</h1>

    <!-- Bouton pour ajouter un patient -->
    <a href="{{ route('admin.patients.create') }}" class="btn btn-primary mb-3">
        + Ajouter un patient
    </a>

    <!-- Tableau des patients -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Sexe</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
            <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->nom }}</td>
                <td>{{ $patient->prenom }}</td>
                <td>{{ $patient->date_naissance }}</td>
                <td>{{ $patient->sexe }}</td>
                <td>{{ $patient->telephone }}</td>
                <td>{{ $patient->email }}</td>
                <td>
                    <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-info btn-sm">Voir</a>
                    <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('admin.patients.destroy', $patient->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Supprimer ce patient ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
