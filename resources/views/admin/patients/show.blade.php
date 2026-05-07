@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Fiche Patient</h1>

    <div class="card mb-4">
        <div class="card-header">
            Informations personnelles
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> {{ $patient->nom }}</p>
            <p><strong>Prénom :</strong> {{ $patient->prenom }}</p>
            <p><strong>Date de naissance :</strong> {{ $patient->date_naissance }}</p>
            <p><strong>Sexe :</strong> {{ $patient->sexe }}</p>
            <p><strong>Téléphone :</strong> {{ $patient->telephone }}</p>
            <p><strong>Adresse :</strong> {{ $patient->adresse }}</p>
            <p><strong>Antécédents médicaux :</strong> {{ $patient->antecedents }}</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            Factures
        </div>
        <div class="card-body">
            @if($patient->factures->count() > 0)
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patient->factures as $facture)
                        <tr>
                            <td>{{ $facture->date_facture }}</td>
                            <td>{{ $facture->montant }} MAD</td>
                            <td>{{ $facture->statut }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>Aucune facture enregistrée pour ce patient.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Retour à la liste</a>
    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning">Modifier</a>
</div>
@endsection
