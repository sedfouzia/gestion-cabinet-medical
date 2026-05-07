@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Détail de l'ordonnance</h2>

    <div class="card shadow">
        <div class="card-body">

            <p><strong>Patient :</strong> {{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}</p>
            <p><strong>Date :</strong> {{ $ordonnance->date }}</p>

            @if($ordonnance->diagnostic)
                <p><strong>Diagnostic :</strong> {{ $ordonnance->diagnostic }}</p>
            @endif

            <h5 class="mt-4">Médicaments</h5>

            @php
                $meds = is_string($ordonnance->medicaments)
                    ? json_decode($ordonnance->medicaments, true)
                    : $ordonnance->medicaments;
                $meds = $meds ?? [];
            @endphp

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Dose</th>
                        <th>Fréquence</th>
                        <th>Durée</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meds as $med)
                        <tr>
                            <td>{{ $med['nom'] }}</td>
                            <td>{{ $med['dose'] }}</td>
                            <td>{{ $med['frequence'] }}</td>
                            <td>{{ $med['duree'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($ordonnance->notes)
                <p><strong>Notes :</strong> {{ $ordonnance->notes }}</p>
            @endif

            <div class="mt-4">
                <a href="{{ route('medecin.ordonnances.pdf', $ordonnance) }}" class="btn btn-danger">
                    Télécharger PDF
                </a>

                <a href="{{ route('medecin.ordonnances.index') }}" class="btn btn-secondary">
                    Retour
                </a>
            </div>

        </div>
    </div>

</div>
@endsection