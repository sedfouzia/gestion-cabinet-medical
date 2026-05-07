@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Nouvelle Ordonnance</h2>

    <form method="POST" action="{{ route('medecin.ordonnances.store') }}">
        @csrf

        {{-- Patient --}}
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
                <option value="">-- Choisir un patient --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">
                        {{ $patient->nom }} {{ $patient->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Date --}}
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>

        {{-- Médicaments --}}
        <h5>Médicaments</h5>

        <table class="table table-bordered" id="medicaments_table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Dose</th>
                    <th>Fréquence</th>
                    <th>Durée</th>
                    <th>
                        <button type="button" id="add_row" class="btn btn-success btn-sm">+</button>
                    </th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td><input type="text" name="medicaments[0][nom]" class="form-control" required></td>
                    <td><input type="text" name="medicaments[0][dose]" class="form-control" required></td>
                    <td><input type="text" name="medicaments[0][frequence]" class="form-control" required></td>
                    <td><input type="text" name="medicaments[0][duree]" class="form-control" required></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        {{-- Conseils --}}
        <div class="mb-3">
            <label class="form-label">Conseils</label>
            <textarea name="conseils" class="form-control"></textarea>
        </div>

        {{-- Bouton --}}
        <button type="submit" class="btn btn-primary w-100">
            Enregistrer & Générer PDF
        </button>

    </form>
</div>

{{-- JS simple --}}
<script>
let index = 1;

document.getElementById('add_row').addEventListener('click', function () {

    let row = `
    <tr>
        <td><input type="text" name="medicaments[${index}][nom]" class="form-control" required></td>
        <td><input type="text" name="medicaments[${index}][dose]" class="form-control" required></td>
        <td><input type="text" name="medicaments[${index}][frequence]" class="form-control" required></td>
        <td><input type="text" name="medicaments[${index}][duree]" class="form-control" required></td>
        <td><button type="button" class="btn btn-danger btn-sm remove_row">-</button></td>
    </tr>
    `;

    document.querySelector('#medicaments_table tbody').insertAdjacentHTML('beforeend', row);
    index++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove_row')) {
        e.target.closest('tr').remove();
    }
});
</script>

@endsection