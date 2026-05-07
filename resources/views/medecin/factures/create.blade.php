@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouvelle facture</h1>

    <form action="{{ route('medecin.factures.store') }}" method="POST">
        @csrf

        <!-- Patient lié à la facture -->
        <div class="mb-3">
            <label for="patient_id" class="form-label">Patient</label>
            <select name="patient_id" id="patient_id" class="form-select" required>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">
                        {{ $patient->nom }} {{ $patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Montant -->
        <div class="mb-3">
            <label for="montant" class="form-label">Montant (MAD)</label>
            <input type="number" name="montant" id="montant" class="form-control" step="0.01" required>
        </div>

        <!-- Date -->
        <div class="mb-3">
            <label for="date" class="form-label">Date de la facture</label>
           
            <input type="date" name="date_facture" class="form-control" required>
        </div>
 


        <!-- Notes -->
        <div class="mb-3">
            <label for="notes" class="form-label">Notes / Observations</label>
            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
